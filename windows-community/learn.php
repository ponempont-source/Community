<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'โซนการเรียนรู้';
$active = 'learn';

$cats = $pdo->query('SELECT * FROM categories ORDER BY id')->fetchAll();
$cat  = (int) ($_GET['cat'] ?? 0);
$per  = 9;
$page = get_page();

$where = $cat ? 'WHERE a.category_id = ?' : '';
$args  = $cat ? [$cat] : [];

$st = $pdo->prepare("SELECT COUNT(*) FROM articles a $where");
$st->execute($args);
$total = (int) $st->fetchColumn();

$offset = ($page - 1) * $per;
$st = $pdo->prepare("SELECT a.id, a.title, a.summary, a.views, a.created_at, c.name AS cat
    FROM articles a LEFT JOIN categories c ON c.id = a.category_id
    $where ORDER BY a.created_at DESC, a.id DESC LIMIT $per OFFSET $offset");
$st->execute($args);
$rows = $st->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>🎓 โซนการเรียนรู้</h1></div>
<div class="chips">
  <a class="chip <?= $cat ? '' : 'on' ?>" href="<?= url('learn.php') ?>">ทั้งหมด</a>
  <?php foreach ($cats as $c): ?>
    <a class="chip <?= $cat == $c['id'] ? 'on' : '' ?>" href="<?= url('learn.php?cat=' . (int) $c['id']) ?>"><?= e($c['name']) ?></a>
  <?php endforeach; ?>
</div>

<?php if (!$rows): ?>
  <div class="box"><div class="empty">ยังไม่มีบทความในหมวดนี้</div></div>
<?php else: ?>
<div class="cards">
  <?php foreach ($rows as $a): ?>
  <a class="card" href="<?= url('article.php?id=' . (int) $a['id']) ?>">
    <div class="card-b">
      <?php if ($a['cat']): ?><span class="tag"><?= e($a['cat']) ?></span><?php endif; ?>
      <h3><?= e($a['title']) ?></h3>
      <p><?= e($a['summary']) ?></p>
      <span class="meta">👁 <?= number_format($a['views']) ?> · <?= e(thai_date($a['created_at'])) ?></span>
    </div>
  </a>
  <?php endforeach; ?>
</div>
<?= pager($total, $per, $page) ?>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
