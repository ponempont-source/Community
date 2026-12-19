<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'videos';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM videos WHERE id = ?');
$st->execute([$id]);
$v = $st->fetch();

if (!$v) {
    http_response_code(404);
    $page_title = 'ไม่พบวิดีโอ';
    include __DIR__ . '/includes/header.php';
    echo '<div class="box"><div class="empty">ไม่พบวิดีโอนี้ <a href="' . url('videos.php') . '">กลับไปโซนวิดีโอ</a></div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

if (empty($_SESSION['viewed_v'][$id])) {
    $pdo->prepare('UPDATE videos SET views = views + 1 WHERE id = ?')->execute([$id]);
    $_SESSION['viewed_v'][$id] = true;
    $v['views']++;
}

$page_title = $v['title'];
include __DIR__ . '/includes/header.php';
?>
<div class="video-wrap">
  <iframe src="https://www.youtube-nocookie.com/embed/<?= e($v['youtube_id']) ?>" title="<?= e($v['title']) ?>"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
</div>
<div class="article">
  <h1><?= e($v['title']) ?></h1>
  <p class="meta">▶ <?= number_format($v['views']) ?> ครั้ง · <?= e(thai_date($v['created_at'])) ?></p>
  <?= render_content($v['description']) ?>
</div>
<p><a href="<?= url('videos.php') ?>">← กลับไปโซนวิดีโอ</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>
