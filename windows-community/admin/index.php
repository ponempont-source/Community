<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$page_title = 'แอดมิน: ภาพรวม';
$wide = true;

$count = function ($t) use ($pdo) {
    return (int) $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
};
$stats = ['สมาชิก' => $count('users'), 'บทความ' => $count('articles'), 'วิดีโอ' => $count('videos'), 'กระทู้' => $count('threads'), 'ความคิดเห็น' => $count('comments')];
$online = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE last_active > (NOW() - INTERVAL 5 MINUTE)")->fetchColumn();
$users = $pdo->query('SELECT display_name, username, role, created_at FROM users ORDER BY created_at DESC LIMIT 5')->fetchAll();
$threads = $pdo->query('SELECT t.id, t.title, t.created_at, u.display_name FROM threads t JOIN users u ON u.id = t.user_id ORDER BY t.created_at DESC LIMIT 5')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_nav.php';
?>
<div class="page-h"><h1>แผงควบคุมผู้ดูแล</h1></div>
<div class="stats">
  <?php foreach ($stats as $k => $n): ?><div class="stat"><b><?= number_format($n) ?></b><span><?= e($k) ?></span></div><?php endforeach; ?>
  <div class="stat"><b><?= $online ?></b><span>ออนไลน์ตอนนี้</span></div>
</div>
<div class="cols" style="grid-template-columns:1fr 1fr">
  <div class="box"><div class="box-h">สมาชิกล่าสุด</div>
    <?php foreach ($users as $u): ?>
      <div class="item"><h4><?= e($u['display_name']) ?> <span class="meta">(<?= e($u['username']) ?>)</span></h4><span class="meta"><?= $u['role'] === 'admin' ? 'แอดมิน' : 'สมาชิก' ?> · สมัคร <?= e(thai_date($u['created_at'])) ?></span></div>
    <?php endforeach; ?>
  </div>
  <div class="box"><div class="box-h">กระทู้ล่าสุด</div>
    <?php if (!$threads): ?><div class="empty">ยังไม่มีกระทู้</div><?php endif; ?>
    <?php foreach ($threads as $t): ?>
      <a class="item" href="<?= url('thread.php?id=' . (int) $t['id']) ?>"><h4><?= e($t['title']) ?></h4><span class="meta">โดย <?= e($t['display_name']) ?> · <?= e(time_ago($t['created_at'])) ?></span></a>
    <?php endforeach; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
