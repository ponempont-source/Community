<?php
track_activity();
$user       = current_user();
$wide       = $wide ?? false;
$active     = $active ?? '';
$page_title = $page_title ?? SITE_NAME;
$flash      = flash();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> | <?= e(SITE_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header class="topbar">
  <div class="topbar-in">
    <a class="logo" href="<?= url('index.php') ?>"><span class="logo-ic">▦</span> <?= e(SITE_NAME) ?></a>
    <button class="nav-toggle" type="button" aria-label="เมนู" id="navToggle">☰</button>
    <nav class="nav" id="mainNav">
      <a href="<?= url('index.php') ?>" class="<?= $active === 'home' ? 'on' : '' ?>">⌂ หน้าหลัก</a>
      <a href="<?= url('learn.php') ?>" class="<?= $active === 'learn' ? 'on' : '' ?>">▣ บทเรียน</a>
      <a href="<?= url('videos.php') ?>" class="<?= $active === 'videos' ? 'on' : '' ?>">▶ วิดีโอ</a>
      <a href="<?= url('forum.php') ?>" class="<?= $active === 'forum' ? 'on' : '' ?>">☁ ชุมชน</a>
      <a href="<?= url('about.php') ?>" class="<?= $active === 'about' ? 'on' : '' ?>">ⓘ เกี่ยวกับเรา</a>
    </nav>
    <form class="search" action="<?= url('search.php') ?>" method="get">
      <input type="search" name="q" placeholder="ค้นหาบทความ..." value="<?= e($_GET['q'] ?? '') ?>" maxlength="100">
    </form>
    <div class="top-user">
      <?php if ($user): ?>
        <a class="who" href="<?= url('profile.php') ?>"><span class="avatar"><?= e(initial($user['display_name'])) ?></span> <?= e($user['display_name']) ?></a>
        <?php if ($user['role'] === 'admin'): ?><a class="btn btn-sm btn-ghost" href="<?= url('admin/index.php') ?>">แอดมิน</a><?php endif; ?>
        <a class="btn btn-sm" href="<?= url('logout.php') ?>">ออกจากระบบ</a>
      <?php else: ?>
        <a class="btn" href="<?= url('login.php') ?>">เข้าสู่ระบบ</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<?php if ($flash): ?>
  <div class="flash <?= $flash['t'] === 'err' ? 'flash-err' : 'flash-ok' ?>"><?= e($flash['m']) ?></div>
<?php endif; ?>

<div class="layout<?= $wide ? ' wide' : '' ?>">
<?php if (!$wide) include __DIR__ . '/sidebar_left.php'; ?>
<main class="main">
