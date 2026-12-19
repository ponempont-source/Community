<?php
$online = $pdo->query("SELECT display_name FROM users WHERE last_active > (NOW() - INTERVAL 5 MINUTE) ORDER BY last_active DESC")->fetchAll();
?>
<aside class="side side-right">
  <?php if (!$user): ?>
  <div class="panel">
    <div class="panel-h">👤 เข้าสู่ระบบสมาชิก</div>
    <form class="panel-b form" action="<?= url('login.php') ?>" method="post">
      <?= csrf_field() ?>
      <input type="text" name="username" placeholder="ชื่อผู้ใช้ / อีเมล" required maxlength="100">
      <input type="password" name="password" placeholder="รหัสผ่าน" required>
      <button class="btn btn-block" type="submit">เข้าสู่ระบบ</button>
      <p class="small center">ยังไม่มีบัญชี? <a href="<?= url('register.php') ?>">สมัครสมาชิก</a></p>
    </form>
  </div>
  <?php else: ?>
  <div class="panel">
    <div class="panel-h">👤 สวัสดี <?= e($user['display_name']) ?></div>
    <div class="panel-b">
      <p class="small muted">เข้าร่วมเมื่อ <?= e(thai_date($user['created_at'])) ?></p>
      <a class="btn btn-block" href="<?= url('new_thread.php') ?>">+ ตั้งกระทู้ใหม่</a>
      <a class="btn btn-block btn-ghost" href="<?= url('profile.php') ?>">โปรไฟล์ของฉัน</a>
    </div>
  </div>
  <?php endif; ?>

  <div class="panel">
    <div class="panel-h"><span class="dot"></span> สมาชิกออนไลน์</div>
    <ul class="plain">
      <li><span class="dot"></span> สมาชิกออนไลน์ <?= count($online) ?> คน</li>
      <?php foreach (array_slice($online, 0, 8) as $o): ?>
        <li>👤 <?= e($o['display_name']) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>
