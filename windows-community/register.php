<?php
require_once __DIR__ . '/includes/functions.php';
if (current_user()) redirect('index.php');
$page_title = 'สมัครสมาชิก';

$errors = [];
$v = ['username' => '', 'email' => '', 'display_name' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $v['username']     = trim($_POST['username'] ?? '');
    $v['email']        = trim($_POST['email'] ?? '');
    $v['display_name'] = trim($_POST['display_name'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{4,20}$/', $v['username'])) $errors[] = 'ชื่อผู้ใช้ต้องเป็นตัวอักษรอังกฤษ ตัวเลข หรือ _ ความยาว 4-20 ตัว';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL) || strlen($v['email']) > 120) $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
    $dl = mb_strlen($v['display_name'], 'UTF-8');
    if ($dl < 2 || $dl > 40) $errors[] = 'ชื่อที่แสดงต้องยาว 2-40 ตัวอักษร';
    if (strlen($pass) < 8) $errors[] = 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร';
    if ($pass !== $pass2) $errors[] = 'รหัสผ่านทั้งสองช่องไม่ตรงกัน';

    if (!$errors) {
        $st = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ? OR email = ?');
        $st->execute([$v['username'], $v['email']]);
        if ($st->fetchColumn() > 0) $errors[] = 'ชื่อผู้ใช้หรืออีเมลนี้ถูกใช้แล้ว';
    }
    if (!$errors) {
        $pdo->prepare('INSERT INTO users (username, email, password, display_name, role) VALUES (?, ?, ?, ?, "member")')
            ->execute([$v['username'], $v['email'], password_hash($pass, PASSWORD_DEFAULT), $v['display_name']]);
        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $pdo->lastInsertId();
        flash('สมัครสมาชิกสำเร็จ ยินดีต้อนรับ!');
        redirect('index.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <div class="page-h"><h1>สมัครสมาชิก</h1></div>
  <form class="box-p form" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if ($errors): ?><div class="err-list"><?php foreach ($errors as $er) echo '<p>' . e($er) . '</p>'; ?></div><?php endif; ?>
    <label for="username">ชื่อผู้ใช้ (ภาษาอังกฤษ)</label>
    <input type="text" id="username" name="username" value="<?= e($v['username']) ?>" maxlength="20" required>
    <label for="display_name">ชื่อที่แสดง</label>
    <input type="text" id="display_name" name="display_name" value="<?= e($v['display_name']) ?>" maxlength="40" required>
    <label for="email">อีเมล</label>
    <input type="email" id="email" name="email" value="<?= e($v['email']) ?>" maxlength="120" required>
    <label for="password">รหัสผ่าน (อย่างน้อย 8 ตัว)</label>
    <input type="password" id="password" name="password" required>
    <label for="password2">ยืนยันรหัสผ่าน</label>
    <input type="password" id="password2" name="password2" required>
    <button class="btn btn-block" type="submit">สมัครสมาชิก</button>
    <p class="small center">มีบัญชีแล้ว? <a href="<?= url('login.php') ?>">เข้าสู่ระบบ</a></p>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
