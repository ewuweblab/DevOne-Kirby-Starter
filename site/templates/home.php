<?php snippet('header') ?>

<section class="hero">
  <h1><?= $page->title() ?></h1>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="hero-text"><?= $page->text()->kt() ?></div>
  <?php endif ?>
</section>

<?php if ($site->children()->listed()->count() > 0): ?>
  <section class="page-list">
    <h2>Pages</h2>
    <ul>
      <?php foreach ($site->children()->listed() as $item): ?>
        <li>
          <a href="<?= $item->url() ?>"><?= $item->title() ?></a>
        </li>
      <?php endforeach ?>
    </ul>
  </section>
<?php endif ?>

<?php snippet('footer') ?>
