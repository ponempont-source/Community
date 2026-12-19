</main>
<?php if (!$wide) include __DIR__ . '/sidebar_right.php'; ?>
</div>

<footer class="footer">
  <div class="footer-in">
    <div>
      <strong>▦ <?= e(SITE_NAME) ?></strong><br>
      <span class="muted small"><?= e(SITE_TAGLINE) ?></span>
    </div>
    <nav class="footer-nav">
      <a href="<?= url('index.php') ?>">หน้าหลัก</a>
      <a href="<?= url('learn.php') ?>">บทเรียน</a>
      <a href="<?= url('videos.php') ?>">วิดีโอ</a>
      <a href="<?= url('forum.php') ?>">ชุมชน</a>
      <a href="<?= url('about.php') ?>">เกี่ยวกับเรา</a>
    </nav>
    <div class="muted small">© <?= date('Y') + 543 ?> <?= e(SITE_NAME) ?>. สงวนลิขสิทธิ์</div>
  </div>
</footer>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
