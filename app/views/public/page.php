<?php $pageTitle = htmlspecialchars($page['title']); ?>
<div class="page-banner"><div class="container"><h1><?= htmlspecialchars($page['title']) ?></h1></div></div>
<div class="container py-4">
  <div class="static-page-content">
    <?= $page['content'] ?>
  </div>
</div>
