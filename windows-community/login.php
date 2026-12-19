<?php
require_once __DIR__ . '/includes/functions.php';
if (current_user()) redirect('index.php');
$page_title = 'เข้าสู่ระบบ';

$error = '';
$next = $_POST['next'] ?? ($_GET['next'] ?? '');
// อนุญาตเฉพาะ path ภายในเว็บเท่านั้น
if (!preg_match('#^/(?![/\\\\])#', $next)) $next = 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $login = trim($_POST['username'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $st = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
    $st->execute([$login, $login]);
    $u = $st->fetch();

    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $u['id'];
        flash('เข้าสู่ระบบสำเร็จ');
        redirect($next);
    }
    $error = 'ชื่อผู้ใช้/อีเมล หรือรหัสผ่านไม่ถูกต้อง';
}

include __DIR__ . '/includes/header.php';
?>
<div class="auth">
  <div class="page-h"><h1>เข้าสู่ระบบ</h1></div>
  <form class="box-p form" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <?php if ($error): ?><div class="err-list"><p><?= e($error) ?></p></div><?php endif; ?>
    <label for="username">ชื่อผู้ใช้ / อีเมล</label>
    <input type="text" id="username" name="username" required maxlength="120">
    <label for="password">รหัสผ่าน</label>
    <input type="password" id="password" name="password" required>
    <button class="btn btn-block" type="submit">เข้าสู่ระบบ</button>
    <p class="small center">ยังไม่มีบัญชี? <a href="<?= url('register.php') ?>">สมัครสมาชิก</a></p>
  </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
