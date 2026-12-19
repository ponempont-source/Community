<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'ค้นหา';

$q = trim($_GET['q'] ?? '');
$arts = $vids = $threads = [];

if ($q !== '') {
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';

    $st = $pdo->prepare('SELECT id, title, summary FROM articles WHERE title LIKE ? OR summary LIKE ? OR content LIKE ? ORDER BY views DESC LIMIT 20');
    $st->execute([$like, $like, $like]);
    $arts = $st->fetchAll();

    $st = $pdo->prepare('SELECT id, title, description FROM videos WHERE title LIKE ? OR description LIKE ? ORDER BY created_at DESC LIMIT 20');
    $st->execute([$like, $like]);
    $vids = $st->fetchAll();

    $st = $pdo->prepare('SELECT id, title, content FROM threads WHERE title LIKE ? OR content LIKE ? ORDER BY created_at DESC LIMIT 20');
    $st->execute([$like, $like]);
    $threads = $st->fetchAll();
}
$sum = count($arts) + count($vids) + count($threads);

include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>🔍 ค้นหา</h1></div>
<form class="box-p form" method="get">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="พิมพ์คำที่ต้องการค้นหา เช่น Windows Update" maxlength="100" required>
  <button class="btn" type="submit">ค้นหา</button>
</form>

<?php if ($q !== ''): ?>
  <p class="muted">ผลการค้นหา "<?= e($q) ?>" พบ <?= $sum ?> รายการ</p>

  <?php if ($arts): ?>
  <div class="box" style="margin-bottom:14px"><div class="box-h">🎓 บทเรียน (<?= count($arts) ?>)</div>
    <?php foreach ($arts as $a): ?>
      <a class="item" href="<?= url('article.php?id=' . (int) $a['id']) ?>"><h4><?= e($a['title']) ?></h4><p><?= e($a['summary']) ?></p></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($vids): ?>
  <div class="box" style="margin-bottom:14px"><div class="box-h">▶ วิดีโอ (<?= count($vids) ?>)</div>
    <?php foreach ($vids as $v): ?>
      <a class="item" href="<?= url('video.php?id=' . (int) $v['id']) ?>"><h4><?= e($v['title']) ?></h4><p><?= e(mb_strimwidth((string) $v['description'], 0, 100, '…', 'UTF-8')) ?></p></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($threads): ?>
  <div class="box" style="margin-bottom:14px"><div class="box-h">☁ กระทู้ (<?= count($threads) ?>)</div>
    <?php foreach ($threads as $t): ?>
      <a class="item" href="<?= url('thread.php?id=' . (int) $t['id']) ?>"><h4><?= e($t['title']) ?></h4><p><?= e(mb_strimwidth((string) $t['content'], 0, 100, '…', 'UTF-8')) ?></p></a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if ($sum === 0): ?><div class="box"><div class="empty">ไม่พบผลลัพธ์ ลองใช้คำอื่น</div></div><?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
