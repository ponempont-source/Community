<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$page_title = 'แอดมิน: จัดการวิดีโอ';
$wide = true;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['action'] ?? '';

    if ($act === 'delete') {
        $pdo->prepare('DELETE FROM videos WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ลบวิดีโอแล้ว');
        redirect('admin/videos.php');
    }

    if ($act === 'save') {
        $id    = (int) ($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $link  = trim($_POST['youtube'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $yid   = youtube_id($link);
        if (mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 200) $errors[] = 'ชื่อวิดีโอต้องยาว 3-200 ตัวอักษร';
        if (!$yid) $errors[] = 'ลิงก์ YouTube ไม่ถูกต้อง (วางลิงก์เต็ม หรือรหัส 11 ตัว)';

        if (!$errors) {
            if ($id) {
                $pdo->prepare('UPDATE videos SET title=?, description=?, youtube_id=? WHERE id=?')->execute([$title, $desc, $yid, $id]);
                flash('แก้ไขวิดีโอแล้ว');
            } else {
                $pdo->prepare('INSERT INTO videos (title, description, youtube_id, author_id) VALUES (?,?,?,?)')
                    ->execute([$title, $desc, $yid, current_user()['id']]);
                flash('เพิ่มวิดีโอแล้ว');
            }
            redirect('admin/videos.php');
        }
        $edit = ['id' => $id, 'title' => $title, 'description' => $desc, 'youtube_id' => $link];
    }
}

if (!isset($edit)) {
    $edit = ['id' => 0, 'title' => '', 'description' => '', 'youtube_id' => ''];
    if (isset($_GET['edit'])) {
        $st = $pdo->prepare('SELECT * FROM videos WHERE id = ?');
        $st->execute([(int) $_GET['edit']]);
        $edit = $st->fetch() ?: $edit;
    }
}
$rows = $pdo->query('SELECT id, title, youtube_id, views, created_at FROM videos ORDER BY created_at DESC, id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_nav.php';
?>
<div class="page-h"><h1>จัดการวิดีโอ</h1></div>

<form class="box-p form" method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
  <h3><?= $edit['id'] ? 'แก้ไขวิดีโอ' : 'เพิ่มวิดีโอใหม่' ?></h3>
  <?php if ($errors): ?><div class="err-list"><?php foreach ($errors as $er) echo '<p>' . e($er) . '</p>'; ?></div><?php endif; ?>
  <label>ชื่อวิดีโอ</label>
  <input type="text" name="title" value="<?= e($edit['title']) ?>" maxlength="200" required>
  <label>ลิงก์ YouTube (เช่น https://www.youtube.com/watch?v=xxxxxxxxxxx)</label>
  <input type="text" name="youtube" value="<?= e($edit['youtube_id']) ?>" required>
  <label>คำอธิบาย</label>
  <textarea name="description"><?= e($edit['description']) ?></textarea>
  <button class="btn" type="submit">บันทึก</button>
  <?php if ($edit['id']): ?><a class="btn btn-ghost" href="<?= url('admin/videos.php') ?>">ยกเลิกการแก้ไข</a><?php endif; ?>
</form>

<div class="table-wrap">
<table class="tbl">
  <tr><th>ชื่อวิดีโอ</th><th>ดู</th><th>วันที่</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><a href="<?= url('video.php?id=' . (int) $r['id']) ?>"><?= e($r['title']) ?></a></td>
    <td><?= number_format($r['views']) ?></td>
    <td><?= e(thai_date($r['created_at'])) ?></td>
    <td>
      <a class="btn btn-sm btn-ghost" href="<?= url('admin/videos.php?edit=' . (int) $r['id']) ?>">แก้ไข</a>
      <form class="inline" method="post" data-confirm="ลบวิดีโอนี้?">
        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="4" class="muted">ยังไม่มีวิดีโอ</td></tr><?php endif; ?>
</table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
