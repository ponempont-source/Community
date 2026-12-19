<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'โซนพูดคุย';
$active = 'forum';

$per  = 10;
$page = get_page();
$total = (int) $pdo->query('SELECT COUNT(*) FROM threads')->fetchColumn();
$offset = ($page - 1) * $per;
$rows = $pdo->query("SELECT t.id, t.title, t.created_at, u.display_name,
    (SELECT COUNT(*) FROM comments c WHERE c.thread_id = t.id) AS cnt
    FROM threads t JOIN users u ON u.id = t.user_id
    ORDER BY t.created_at DESC, t.id DESC LIMIT $per OFFSET $offset")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="page-h">
  <h1>☁ โซนพูดคุย</h1>
  <a class="btn" href="<?= url('new_thread.php') ?>">+ ตั้งกระทู้ใหม่</a>
</div>
<div class="box">
  <?php if (!$rows): ?><div class="empty">ยังไม่มีกระทู้ มาตั้งกระทู้แรกกันเลย</div><?php endif; ?>
  <?php foreach ($rows as $t): ?>
  <a class="thread-row" href="<?= url('thread.php?id=' . (int) $t['id']) ?>">
    <span class="avatar"><?= e(initial($t['display_name'])) ?></span>
    <div>
      <h4><?= e($t['title']) ?></h4>
      <span class="meta">โดย <?= e($t['display_name']) ?> · <?= e(time_ago($t['created_at'])) ?></span>
    </div>
    <div class="cnt"><b><?= (int) $t['cnt'] ?></b>ความเห็น</div>
  </a>
  <?php endforeach; ?>
</div>
<?= pager($total, $per, $page) ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
