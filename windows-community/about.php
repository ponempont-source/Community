<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'เกี่ยวกับเรา';
$active = 'about';

$stats = [
    'สมาชิก'  => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'บทความ' => (int) $pdo->query('SELECT COUNT(*) FROM articles')->fetchColumn(),
    'วิดีโอ'  => (int) $pdo->query('SELECT COUNT(*) FROM videos')->fetchColumn(),
    'กระทู้'  => (int) $pdo->query('SELECT COUNT(*) FROM threads')->fetchColumn(),
];
include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>ⓘ เกี่ยวกับเรา</h1></div>

<div class="stats">
  <?php foreach ($stats as $k => $n): ?><div class="stat"><b><?= number_format($n) ?></b><span><?= e($k) ?></span></div><?php endforeach; ?>
</div>

<div class="article">
  <h3>เกี่ยวกับโครงงาน</h3>
  <p><?= e(SITE_NAME) ?> คือเว็บไซต์ชุมชนออนไลน์เพื่อการแลกเปลี่ยนความรู้ด้านระบบปฏิบัติการ Windows จัดทำขึ้นเพื่อรวบรวมความรู้ที่กระจัดกระจายไว้ในที่เดียว ให้นักศึกษาและผู้สนใจค้นหาและเรียนรู้ได้สะดวก</p>
  <h3>3 โซนหลัก</h3>
  <ul>
    <li>โซนการเรียนรู้ รวบรวมบทความและคู่มือการใช้งาน การตั้งค่า และการแก้ปัญหา Windows</li>
    <li>โซนวิดีโอ รวบรวมวิดีโอสอนและสาธิตขั้นตอนการใช้งาน</li>
    <li>โซนพูดคุย ตั้งกระทู้ถามตอบและแลกเปลี่ยนประสบการณ์ระหว่างสมาชิก</li>
  </ul>
  <h3>ผู้จัดทำ</h3>
  <ul>
    <li>นายกิตติศักดิ์ พวงสุมาลี</li>
    <li>นายจารุทรรศน์ บุญมา</li>
  </ul>
  <p class="muted small">ครูที่ปรึกษาร่วมโครงงาน: นายธนพล อ่อนพุก · แก้ไขข้อความในหน้านี้ได้ที่ไฟล์ about.php</p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
