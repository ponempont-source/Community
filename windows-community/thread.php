<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'forum';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT t.*, u.display_name, u.role FROM threads t JOIN users u ON u.id = t.user_id WHERE t.id = ?');
$st->execute([$id]);
$t = $st->fetch();

if (!$t) {
    http_response_code(404);
    $page_title = 'ไม่พบกระทู้';
    include __DIR__ . '/includes/header.php';
    echo '<div class="box"><div class="empty">ไม่พบกระทู้นี้ <a href="' . url('forum.php') . '">กลับไปโซนพูดคุย</a></div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$me = current_user();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    require_login();
    $act = $_POST['action'] ?? '';

    if ($act === 'comment') {
        $c = trim($_POST['content'] ?? '');
        if (mb_strlen($c, 'UTF-8') < 2) {
            $errors[] = 'กรุณาพิมพ์ความคิดเห็นอย่างน้อย 2 ตัวอักษร';
        } elseif (mb_strlen($c, 'UTF-8') > 3000) {
            $errors[] = 'ความคิดเห็นยาวเกิน 3,000 ตัวอักษร';
        } else {
            $pdo->prepare('INSERT INTO comments (thread_id, user_id, content) VALUES (?, ?, ?)')->execute([$id, $me['id'], $c]);
            flash('ส่งความคิดเห็นแล้ว');
            redirect('thread.php?id=' . $id . '#end');
        }
    } elseif ($act === 'del_comment') {
        $cid = (int) ($_POST['cid'] ?? 0);
        $q = $pdo->prepare('SELECT user_id FROM comments WHERE id = ? AND thread_id = ?');
        $q->execute([$cid, $id]);
        $row = $q->fetch();
        if ($row && ($row['user_id'] == $me['id'] || is_admin())) {
            $pdo->prepare('DELETE FROM comments WHERE id = ?')->execute([$cid]);
            flash('ลบความคิดเห็นแล้ว');
        }
        redirect('thread.php?id=' . $id);
    } elseif ($act === 'del_thread') {
        if ($t['user_id'] == $me['id'] || is_admin()) {
            $pdo->prepare('DELETE FROM threads WHERE id = ?')->execute([$id]);
            flash('ลบกระทู้แล้ว');
            redirect('forum.php');
        }
    }
}

if (empty($_SESSION['viewed_t'][$id])) {
    $pdo->prepare('UPDATE threads SET views = views + 1 WHERE id = ?')->execute([$id]);
    $_SESSION['viewed_t'][$id] = true;
    $t['views']++;
}

$cs = $pdo->prepare('SELECT c.*, u.display_name, u.role FROM comments c JOIN users u ON u.id = c.user_id WHERE c.thread_id = ? ORDER BY c.created_at, c.id');
$cs->execute([$id]);
$comments = $cs->fetchAll();

$page_title = $t['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1><?= e($t['title']) ?></h1></div>

<div class="post">
  <div class="post-u">
    <span class="avatar"><?= e(initial($t['display_name'])) ?></span>
    <div><?= e($t['display_name']) ?><?php if ($t['role'] === 'admin'): ?><br><span class="role">แอดมิน</span><?php endif; ?></div>
  </div>
  <div class="post-b">
    <div class="meta"><?= e(thai_date($t['created_at'])) ?> · <?= e(time_ago($t['created_at'])) ?> · 👁 <?= number_format($t['views']) ?></div>
    <?= render_content($t['content']) ?>
    <?php if ($me && ($t['user_id'] == $me['id'] || is_admin())): ?>
      <form class="inline" method="post" data-confirm="ลบกระทู้นี้และความคิดเห็นทั้งหมด?">
        <?= csrf_field() ?><input type="hidden" name="action" value="del_thread">
        <button class="btn btn-sm btn-danger" type="submit">ลบกระทู้</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<h3>ความคิดเห็น (<?= count($comments) ?>)</h3>
<?php foreach ($comments as $c): ?>
<div class="post">
  <div class="post-u">
    <span class="avatar"><?= e(initial($c['display_name'])) ?></span>
    <div><?= e($c['display_name']) ?><?php if ($c['role'] === 'admin'): ?><br><span class="role">แอดมิน</span><?php endif; ?></div>
  </div>
  <div class="post-b">
    <div class="meta"><?= e(time_ago($c['created_at'])) ?></div>
    <?= render_content($c['content']) ?>
    <?php if ($me && ($c['user_id'] == $me['id'] || is_admin())): ?>
      <form class="inline" method="post" data-confirm="ลบความคิดเห็นนี้?">
        <?= csrf_field() ?><input type="hidden" name="action" value="del_comment"><input type="hidden" name="cid" value="<?= (int) $c['id'] ?>">
        <button class="btn btn-sm btn-ghost" type="submit">ลบ</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>

<div id="end"></div>
<?php if ($me): ?>
<form class="box-p form" method="post">
  <?= csrf_field() ?><input type="hidden" name="action" value="comment">
  <?php if ($errors): ?><div class="err-list"><?php foreach ($errors as $er) echo '<p>' . e($er) . '</p>'; ?></div><?php endif; ?>
  <label for="content">แสดงความคิดเห็น</label>
  <textarea id="content" name="content" maxlength="3000" required></textarea>
  <button class="btn" type="submit">ส่งความคิดเห็น</button>
</form>
<?php else: ?>
<div class="box-p">กรุณา <a href="<?= url('login.php?next=' . urlencode($_SERVER['REQUEST_URI'])) ?>">เข้าสู่ระบบ</a> หรือ <a href="<?= url('register.php') ?>">สมัครสมาชิก</a> เพื่อแสดงความคิดเห็น</div>
<?php endif; ?>
<p><a href="<?= url('forum.php') ?>">← กลับไปโซนพูดคุย</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>
