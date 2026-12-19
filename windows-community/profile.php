<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$page_title = 'โปรไฟล์ของฉัน';

$me = current_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['action'] ?? '';

    if ($act === 'name') {
        $name = trim($_POST['display_name'] ?? '');
        $len = mb_strlen($name, 'UTF-8');
        if ($len < 2 || $len > 40) {
            $errors[] = 'ชื่อที่แสดงต้องยาว 2-40 ตัวอักษร';
        } else {
            $pdo->prepare('UPDATE users SET display_name = ? WHERE id = ?')->execute([$name, $me['id']]);
            flash('บันทึกชื่อที่แสดงแล้ว');
            redirect('profile.php');
        }
    } elseif ($act === 'pass') {
        $old = $_POST['old'] ?? '';
        $new = $_POST['new'] ?? '';
        $new2 = $_POST['new2'] ?? '';
        if (!password_verify($old, $me['password'])) $errors[] = 'รหัสผ่านเดิมไม่ถูกต้อง';
        if (strlen($new) < 8) $errors[] = 'รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร';
        if ($new !== $new2) $errors[] = 'รหัสผ่านใหม่ทั้งสองช่องไม่ตรงกัน';
        if (!$errors) {
            $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            flash('เปลี่ยนรหัสผ่านแล้ว');
            redirect('profile.php');
        }
    }
}

$mt = $pdo->prepare('SELECT id, title, created_at FROM threads WHERE user_id = ? ORDER BY created_at DESC LIMIT 10');
$mt->execute([$me['id']]);
$mine = $mt->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>👤 โปรไฟล์ของฉัน</h1></div>
<?php if ($errors): ?><div class="err-list"><?php foreach ($errors as $er) echo '<p>' . e($er) . '</p>'; ?></div><?php endif; ?>

<div class="box-p">
  <p><b>ชื่อผู้ใช้:</b> <?= e($me['username']) ?> &nbsp; <b>อีเมล:</b> <?= e($me['email']) ?> &nbsp; <b>สิทธิ์:</b> <?= $me['role'] === 'admin' ? 'ผู้ดูแลระบบ' : 'สมาชิก' ?></p>
  <p class="muted small">สมัครเมื่อ <?= e(thai_date($me['created_at'])) ?></p>
</div>

<form class="box-p form" method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="name">
  <h3>เปลี่ยนชื่อที่แสดง</h3>
  <input type="text" name="display_name" value="<?= e($me['display_name']) ?>" maxlength="40" required>
  <button class="btn" type="submit">บันทึก</button>
</form>

<form class="box-p form" method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="pass">
  <h3>เปลี่ยนรหัสผ่าน</h3>
  <label>รหัสผ่านเดิม</label><input type="password" name="old" required>
  <label>รหัสผ่านใหม่ (อย่างน้อย 8 ตัว)</label><input type="password" name="new" required>
  <label>ยืนยันรหัสผ่านใหม่</label><input type="password" name="new2" required>
  <button class="btn" type="submit">เปลี่ยนรหัสผ่าน</button>
</form>

<div class="box">
  <div class="box-h">กระทู้ของฉัน</div>
  <?php if (!$mine): ?><div class="empty">ยังไม่มีกระทู้</div><?php endif; ?>
  <?php foreach ($mine as $t): ?>
    <a class="item" href="<?= url('thread.php?id=' . (int) $t['id']) ?>"><h4><?= e($t['title']) ?></h4><span class="meta"><?= e(time_ago($t['created_at'])) ?></span></a>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
