<?php
require_once __DIR__ . '/includes/functions.php';
$active = 'learn';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT a.*, c.name AS cat, u.display_name AS author
    FROM articles a LEFT JOIN categories c ON c.id = a.category_id
    LEFT JOIN users u ON u.id = a.author_id WHERE a.id = ?');
$st->execute([$id]);
$a = $st->fetch();

if (!$a) {
    http_response_code(404);
    $page_title = 'ไม่พบบทความ';
    include __DIR__ . '/includes/header.php';
    echo '<div class="box"><div class="empty">ไม่พบบทความนี้ <a href="' . url('learn.php') . '">กลับไปโซนการเรียนรู้</a></div></div>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

// นับยอดอ่านครั้งเดียวต่อบทความต่อเซสชัน
if (empty($_SESSION['viewed_a'][$id])) {
    $pdo->prepare('UPDATE articles SET views = views + 1 WHERE id = ?')->execute([$id]);
    $_SESSION['viewed_a'][$id] = true;
    $a['views']++;
}

$rel = $pdo->prepare('SELECT id, title FROM articles WHERE category_id <=> ? AND id <> ? ORDER BY created_at DESC LIMIT 4');
$rel->execute([$a['category_id'], $id]);
$related = $rel->fetchAll();

$page_title = $a['title'];
include __DIR__ . '/includes/header.php';
?>
<article class="article">
  <?php if ($a['cat']): ?><span class="tag"><?= e($a['cat']) ?></span><?php endif; ?>
  <h1><?= e($a['title']) ?></h1>
  <p class="meta">โดย <?= e($a['author'] ?? 'ผู้ดูแลระบบ') ?> · <?= e(thai_date($a['created_at'])) ?> · 👁 <?= number_format($a['views']) ?> ครั้ง</p>
  <?= render_content($a['content']) ?>
</article>

<?php if ($related): ?>
<div class="box" style="margin-top:14px">
  <div class="box-h">บทความที่เกี่ยวข้อง</div>
  <?php foreach ($related as $r): ?>
    <a class="item" href="<?= url('article.php?id=' . (int) $r['id']) ?>"><h4><?= e($r['title']) ?></h4></a>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<p><a href="<?= url('learn.php') ?>">← กลับไปโซนการเรียนรู้</a></p>
<?php include __DIR__ . '/includes/footer.php'; ?>
