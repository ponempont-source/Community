<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$page_title = 'แอดมิน: จัดการสมาชิก';
$wide = true;
$me = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['action'] ?? '';
    $id  = (int) ($_POST['id'] ?? 0);

    if ($id === (int) $me['id']) {
        flash('ไม่สามารถแก้ไขบัญชีของตัวเองในหน้านี้ได้', 'err');
    } elseif ($act === 'role') {
        $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'member';
        $pdo->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
        flash('เปลี่ยนสิทธิ์แล้ว');
    } elseif ($act === 'delete') {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        flash('ลบสมาชิกแล้ว (รวมกระทู้และความคิดเห็นของสมาชิกคนนั้น)');
    }
    redirect('admin/users.php');
}

$rows = $pdo->query('SELECT id, username, email, display_name, role, created_at, last_active FROM users ORDER BY created_at DESC, id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_nav.php';
?>
<div class="page-h"><h1>จัดการสมาชิก</h1></div>
<div class="table-wrap">
<table class="tbl">
  <tr><th>ชื่อที่แสดง</th><th>ชื่อผู้ใช้</th><th>อีเมล</th><th>สิทธิ์</th><th>สมัคร</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= e($r['display_name']) ?></td>
    <td><?= e($r['username']) ?></td>
    <td><?= e($r['email']) ?></td>
    <td><?= $r['role'] === 'admin' ? 'แอดมิน' : 'สมาชิก' ?></td>
    <td><?= e(thai_date($r['created_at'])) ?></td>
    <td>
      <?php if ((int) $r['id'] !== (int) $me['id']): ?>
      <form class="inline" method="post">
        <?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <input type="hidden" name="role" value="<?= $r['role'] === 'admin' ? 'member' : 'admin' ?>">
        <button class="btn btn-sm btn-ghost" type="submit"><?= $r['role'] === 'admin' ? 'ถอดสิทธิ์แอดมิน' : 'ตั้งเป็นแอดมิน' ?></button>
      </form>
      <form class="inline" method="post" data-confirm="ลบสมาชิกคนนี้ พร้อมกระทู้และความคิดเห็นทั้งหมดของเขา?">
        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
      </form>
      <?php else: ?><span class="muted small">(คุณ)</span><?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
