<?php snippet('header') ?>

<article class="page">
  <h1><?= $page->title() ?></h1>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="page-text"><?= $page->text()->kt() ?></div>
  <?php endif ?>
</article>

<?php snippet('footer') ?>
