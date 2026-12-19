<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'ดาวน์โหลด';
$active = 'download';

// แก้ไข/เพิ่มรายการดาวน์โหลดได้ที่นี่ (ลิงก์ไปยังเว็บไซต์ทางการ)
$items = [
    ['Windows 11 (เครื่องมือสร้างสื่อติดตั้ง)', 'ดาวน์โหลดไฟล์ติดตั้งและเครื่องมือสร้างแฟลชไดรฟ์ จาก Microsoft', 'https://www.microsoft.com/software-download/windows11'],
    ['Windows 10', 'ดาวน์โหลดไฟล์ติดตั้ง Windows 10 จาก Microsoft', 'https://www.microsoft.com/software-download/windows10'],
    ['Visual Studio Code', 'โปรแกรมแก้ไขโค้ดฟรีจาก Microsoft', 'https://code.visualstudio.com/'],
    ['XAMPP', 'โปรแกรมจำลองเว็บเซิร์ฟเวอร์ PHP + MySQL', 'https://www.apachefriends.org/'],
];
include __DIR__ . '/includes/header.php';
?>
<div class="page-h"><h1>▦ ดาวน์โหลด</h1></div>
<p class="muted">ลิงก์ดาวน์โหลดจากเว็บไซต์ทางการของผู้พัฒนา ควรดาวน์โหลดจากต้นทางเท่านั้นเพื่อความปลอดภัย</p>
<div class="box">
  <?php foreach ($items as $it): ?>
    <a class="item" href="<?= e($it[2]) ?>" target="_blank" rel="noopener noreferrer">
      <h4>⬇ <?= e($it[0]) ?></h4><p><?= e($it[1]) ?></p>
    </a>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
