<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'หน้าหลัก';
$active = 'home';

$arts = $pdo->query('SELECT id, title, summary, views FROM articles ORDER BY views DESC, created_at DESC LIMIT 3')->fetchAll();
$vids = $pdo->query('SELECT id, title, description, youtube_id, views FROM videos ORDER BY created_at DESC LIMIT 3')->fetchAll();
$threads = $pdo->query('SELECT t.id, t.title, t.created_at, u.display_name,
    (SELECT COUNT(*) FROM comments c WHERE c.thread_id = t.id) AS cnt
    FROM threads t JOIN users u ON u.id = t.user_id ORDER BY t.created_at DESC LIMIT 3')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <span class="badge">ยินดีต้อนรับสู่</span>
    <h1>Windows <em>Community</em></h1>
    <p>แหล่งรวมความรู้ แบ่งปันประสบการณ์<br>และแลกเปลี่ยนความรู้เกี่ยวกับ Windows</p>
    <div class="ticks">
      <span><span class="dot"></span>เรียนรู้ได้ง่าย</span>
      <span><span class="dot"></span>อัปเดตความรู้ใหม่</span>
      <span><span class="dot"></span>ชุมชนคุณภาพ</span>
    </div>
    <a class="btn" href="<?= url('learn.php') ?>">เริ่มต้นเรียนรู้ →</a>
  </div>
  <div class="winlogo" aria-hidden="true">
    <?php for ($i = 0; $i < 16; $i++) echo '<i></i>'; ?>
  </div>
</section>

<section class="zones">
  <a class="zone z1" href="<?= url('learn.php') ?>"><h3>🎓 โซนการเรียนรู้</h3><p>บทเรียน เทคนิค และความรู้เกี่ยวกับ Windows</p></a>
  <a class="zone z2" href="<?= url('videos.php') ?>"><h3>▶ โซนวิดีโอ</h3><p>คลิปสอนการใช้งานและเทคนิคต่าง ๆ</p></a>
  <a class="zone z3" href="<?= url('forum.php') ?>"><h3>☁ โซนพูดคุย</h3><p>แลกเปลี่ยนความรู้และสอบถามปัญหา</p></a>
</section>

<section class="cols">
  <div class="box">
    <div class="box-h">📕 บทความน่าอ่าน</div>
    <?php if (!$arts): ?><div class="empty">ยังไม่มีบทความ</div><?php endif; ?>
    <?php foreach ($arts as $a): ?>
      <a class="item" href="<?= url('article.php?id=' . (int) $a['id']) ?>">
        <h4><?= e($a['title']) ?></h4>
        <p><?= e($a['summary']) ?></p>
        <span class="meta">👁 <?= number_format($a['views']) ?> ครั้ง</span>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="box">
    <div class="box-h">▶ วิดีโอแนะนำ</div>
    <?php if (!$vids): ?>
      <div class="empty">ยังไม่มีวิดีโอ<br><span class="small">แอดมินเพิ่มได้ที่เมนู แอดมิน > วิดีโอ</span></div>
    <?php else: $first = array_shift($vids); ?>
      <a class="vthumb" style="background-image:url('https://img.youtube.com/vi/<?= e($first['youtube_id']) ?>/hqdefault.jpg')" href="<?= url('video.php?id=' . (int) $first['id']) ?>" aria-label="<?= e($first['title']) ?>"></a>
      <a class="item" href="<?= url('video.php?id=' . (int) $first['id']) ?>">
        <h4><?= e($first['title']) ?></h4>
        <p><?= e(mb_strimwidth((string) $first['description'], 0, 80, '…', 'UTF-8')) ?></p>
        <span class="meta">▶ <?= number_format($first['views']) ?> ครั้ง</span>
      </a>
      <?php foreach ($vids as $v): ?>
        <a class="item" href="<?= url('video.php?id=' . (int) $v['id']) ?>">
          <h4>▶ <?= e($v['title']) ?></h4>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

  <div class="box">
    <div class="box-h">☁ กระทู้ล่าสุด</div>
    <?php if (!$threads): ?><div class="empty">ยังไม่มีกระทู้</div><?php endif; ?>
    <?php foreach ($threads as $t): ?>
      <a class="item" href="<?= url('thread.php?id=' . (int) $t['id']) ?>">
        <h4>👤 <?= e($t['title']) ?></h4>
        <p>โดย <?= e($t['display_name']) ?> · <?= e(time_ago($t['created_at'])) ?></p>
        <span class="meta">ความคิดเห็น <?= (int) $t['cnt'] ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
