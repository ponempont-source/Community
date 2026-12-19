<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$page_title = 'ตั้งกระทู้ใหม่';
$active = 'forum';

$errors = [];
$title = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    if (mb_strlen($title, 'UTF-8') < 5 || mb_strlen($title, 'UTF-8') > 150) $errors[] = 'หัวข้อต้องยาว 5-150 ตัวอักษร';
    if (mb_strlen($content, 'UTF-8') < 10) $errors[] = 'เนื้อหาต้องยาวอย่างน้อย 10 ตัวอักษร';
    if (mb_strlen($content, 'UTF-8') > 5000) $errors[] = 'เนื้อหายาวเกิน 5,000 ตัวอักษร';
    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO threads (user_id, title, content) VALUES (?, ?, ?)');
        $st->execute([current_user()['id'], $title, $content]);
        flash('ตั้งกระทู้เรียบร้อยแล้ว');
        redirect('thread.php?id=' . $pdo->lastInsertId());
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>ตั้งกระทู้ใหม่</h1></div>
<form class="box-p form" method="post">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="err-list"><?php foreach ($errors as $er) echo '<p>' . e($er) . '</p>'; ?></div><?php endif; ?>
  <label for="title">หัวข้อ</label>
  <input type="text" id="title" name="title" value="<?= e($title) ?>" maxlength="150" required>
  <label for="content">รายละเอียด</label>
  <textarea id="content" name="content" maxlength="5000" required><?= e($content) ?></textarea>
  <button class="btn" type="submit">โพสต์กระทู้</button>
  <a class="btn btn-ghost" href="<?= url('forum.php') ?>">ยกเลิก</a>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
