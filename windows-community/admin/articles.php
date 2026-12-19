<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$page_title = 'แอดมิน: จัดการบทความ';
$wide = true;

$cats = $pdo->query('SELECT * FROM categories ORDER BY id')->fetchAll();
$catIds = array_column($cats, 'id');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['action'] ?? '';

    if ($act === 'delete') {
        $pdo->prepare('DELETE FROM articles WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('ลบบทความแล้ว');
        redirect('admin/articles.php');
    }

    if ($act === 'save') {
        $id      = (int) ($_POST['id'] ?? 0);
        $cat     = (int) ($_POST['category_id'] ?? 0);
        $title   = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $content = trim($_POST['content'] ?? '');
        if (!in_array($cat, $catIds)) $cat = null;
        if (mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 200) $errors[] = 'หัวข้อต้องยาว 3-200 ตัวอักษร';
        if (mb_strlen($summary, 'UTF-8') > 300) $errors[] = 'คำอธิบายสั้นต้องไม่เกิน 300 ตัวอักษร';
        if (mb_strlen($content, 'UTF-8') < 10) $errors[] = 'เนื้อหาต้องยาวอย่างน้อย 10 ตัวอักษร';

        if (!$errors) {
            if ($id) {
                $pdo->prepare('UPDATE articles SET category_id=?, title=?, summary=?, content=? WHERE id=?')
                    ->execute([$cat, $title, $summary, $content, $id]);
                flash('แก้ไขบทความแล้ว');
            } else {
                $pdo->prepare('INSERT INTO articles (category_id, title, summary, content, author_id) VALUES (?,?,?,?,?)')
                    ->execute([$cat, $title, $summary, $content, current_user()['id']]);
                flash('เพิ่มบทความแล้ว');
            }
            redirect('admin/articles.php');
        }
        $edit = ['id' => $id, 'category_id' => $cat, 'title' => $title, 'summary' => $summary, 'content' => $content];
    }
}

if (!isset($edit)) {
    $edit = ['id' => 0, 'category_id' => 0, 'title' => '', 'summary' => '', 'content' => ''];
    if (isset($_GET['edit'])) {
        $st = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
        $st->execute([(int) $_GET['edit']]);
        $edit = $st->fetch() ?: $edit;
    }
}

$rows = $pdo->query('SELECT a.id, a.title, a.views, a.created_at, c.name AS cat FROM articles a LEFT JOIN categories c ON c.id = a.category_id ORDER BY a.created_at DESC, a.id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_nav.php';
?>
<div class="page-h"><h1>จัดการบทความ</h1></div>

<form class="box-p form" method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
  <h3><?= $edit['id'] ? 'แก้ไขบทความ' : 'เพิ่มบทความใหม่' ?></h3>
  <?php if ($errors): ?><div class="err-list"><?php foreach ($errors as $er) echo '<p>' . e($er) . '</p>'; ?></div><?php endif; ?>
  <label>หมวดหมู่</label>
  <select name="category_id">
    <option value="0">— ไม่ระบุ —</option>
    <?php foreach ($cats as $c): ?><option value="<?= (int) $c['id'] ?>" <?= $edit['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
  </select>
  <label>หัวข้อ</label>
  <input type="text" name="title" value="<?= e($edit['title']) ?>" maxlength="200" required>
  <label>คำอธิบายสั้น (แสดงในรายการ)</label>
  <input type="text" name="summary" value="<?= e($edit['summary']) ?>" maxlength="300">
  <label>เนื้อหา (ขึ้นหัวข้อย่อยด้วย "## " และรายการด้วย "- " ที่ต้นบรรทัด)</label>
  <textarea name="content" style="min-height:260px" required><?= e($edit['content']) ?></textarea>
  <button class="btn" type="submit">บันทึก</button>
  <?php if ($edit['id']): ?><a class="btn btn-ghost" href="<?= url('admin/articles.php') ?>">ยกเลิกการแก้ไข</a><?php endif; ?>
</form>

<div class="table-wrap">
<table class="tbl">
  <tr><th>หัวข้อ</th><th>หมวด</th><th>อ่าน</th><th>วันที่</th><th></th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><a href="<?= url('article.php?id=' . (int) $r['id']) ?>"><?= e($r['title']) ?></a></td>
    <td><?= e($r['cat'] ?? '-') ?></td>
    <td><?= number_format($r['views']) ?></td>
    <td><?= e(thai_date($r['created_at'])) ?></td>
    <td>
      <a class="btn btn-sm btn-ghost" href="<?= url('admin/articles.php?edit=' . (int) $r['id']) ?>">แก้ไข</a>
      <form class="inline" method="post" data-confirm="ลบบทความนี้?">
        <?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
        <button class="btn btn-sm btn-danger" type="submit">ลบ</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="muted">ยังไม่มีบทความ</td></tr><?php endif; ?>
</table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
