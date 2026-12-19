<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'โซนวิดีโอ';
$active = 'videos';

$per  = 9;
$page = get_page();
$total = (int) $pdo->query('SELECT COUNT(*) FROM videos')->fetchColumn();
$offset = ($page - 1) * $per;
$rows = $pdo->query("SELECT id, title, description, youtube_id, views, created_at FROM videos ORDER BY created_at DESC, id DESC LIMIT $per OFFSET $offset")->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>▶ โซนวิดีโอ</h1></div>
<?php if (!$rows): ?>
  <div class="box"><div class="empty">ยังไม่มีวิดีโอ<?php if (is_admin()): ?><br><a href="<?= url('admin/videos.php') ?>">เพิ่มวิดีโอ</a><?php endif; ?></div></div>
<?php else: ?>
<div class="cards">
  <?php foreach ($rows as $v): ?>
  <a class="card" href="<?= url('video.php?id=' . (int) $v['id']) ?>">
    <div class="vthumb" style="background-image:url('https://img.youtube.com/vi/<?= e($v['youtube_id']) ?>/hqdefault.jpg')"></div>
    <div class="card-b">
      <h3><?= e($v['title']) ?></h3>
      <p><?= e(mb_strimwidth((string) $v['description'], 0, 90, '…', 'UTF-8')) ?></p>
      <span class="meta">▶ <?= number_format($v['views']) ?> · <?= e(thai_date($v['created_at'])) ?></span>
    </div>
  </a>
  <?php endforeach; ?>
</div>
<?= pager($total, $per, $page) ?>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
