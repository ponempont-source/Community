<?php $cur = basename($_SERVER['SCRIPT_NAME']); ?>
<div class="admin-nav">
  <a class="btn btn-sm <?= $cur === 'index.php' ? '' : 'btn-ghost' ?>" href="<?= url('admin/index.php') ?>">ภาพรวม</a>
  <a class="btn btn-sm <?= $cur === 'articles.php' ? '' : 'btn-ghost' ?>" href="<?= url('admin/articles.php') ?>">บทความ</a>
  <a class="btn btn-sm <?= $cur === 'videos.php' ? '' : 'btn-ghost' ?>" href="<?= url('admin/videos.php') ?>">วิดีโอ</a>
  <a class="btn btn-sm <?= $cur === 'forum.php' ? '' : 'btn-ghost' ?>" href="<?= url('admin/forum.php') ?>">กระทู้</a>
  <a class="btn btn-sm <?= $cur === 'users.php' ? '' : 'btn-ghost' ?>" href="<?= url('admin/users.php') ?>">สมาชิก</a>
</div>
