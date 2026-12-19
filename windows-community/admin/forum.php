<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$page_title = 'แอดมิน: จัดการกระทู้';
$wide = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['action'] ?? '') === 'delete') {
        $pdo->prepare('DELETE FROM threads WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ลบกระทู้แล้ว');
    }
    redirect('admin/forum.php');
}

$rows = $pdo->query('SELECT t.id, t.title, t.created_at, u.display_name,
    (SELECT COUNT(*) FROM comments c WHERE c.thread_id = t.id) AS cnt
    FROM threads t JOIN users u ON u.id = t.user_id ORDER BY t.created_at DESC, t.id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_nav.php';
?>
<div class="page-h"><h1>จัดการกระทู้</h1></div>
<div class="table-wrap">
<table class="tbl">
  <tr><th>หัวข้อ</th><th>ผู้ตั้ง</th><th>ความเห็น</th><th>วันที่</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><a href="<?= url('thread.php?id=' . (int) $r['id']) ?>"><?= e($r['title']) ?></a></td>
    <td><?= e($r['display_name']) ?></td>
    <td><?= (int) $r['cnt'] ?></td>
    <td><?= e(thai_date($r['created_at'])) ?></td>
    <td>
      <form class="inline" method="post" data-confirm="ลบกระทู้นี้และความคิดเห็นทั้งหมด?">
        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="muted">ยังไม่มีกระทู้</td></tr><?php endif; ?>
</table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
