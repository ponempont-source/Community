<?php
$feat = $pdo->query('SELECT id, title, summary FROM articles ORDER BY views DESC, created_at DESC LIMIT 1')->fetch();
?>
<aside class="side side-left">
  <div class="panel">
    <div class="panel-h">☰ เมนูหลัก</div>
    <ul class="menu">
      <li><a class="<?= $active === 'home' ? 'on' : '' ?>" href="<?= url('index.php') ?>">⌂ หน้าหลัก</a></li>
      <li><a class="<?= $active === 'learn' ? 'on' : '' ?>" href="<?= url('learn.php') ?>">🎓 บทเรียน Windows</a></li>
      <li><a class="<?= $active === 'videos' ? 'on' : '' ?>" href="<?= url('videos.php') ?>">▶ วิดีโอสอน</a></li>
      <li><a class="<?= $active === 'forum' ? 'on' : '' ?>" href="<?= url('forum.php') ?>">☁ เว็บบอร์ด</a></li>
      <li><a class="<?= $active === 'download' ? 'on' : '' ?>" href="<?= url('download.php') ?>">▦ ดาวน์โหลด</a></li>
    </ul>
  </div>
  <?php if ($feat): ?>
  <a class="panel feat" href="<?= url('article.php?id=' . (int) $feat['id']) ?>">
    <div class="feat-art"><span></span><span></span><span></span></div>
    <div class="feat-body">
      <h4><?= e($feat['title']) ?></h4>
      <p><?= e($feat['summary']) ?></p>
    </div>
  </a>
  <?php endif; ?>
</aside>
