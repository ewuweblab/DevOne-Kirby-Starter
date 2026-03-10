<!DOCTYPE html>
<html lang="<?= $kirby->language() ? $kirby->language()->code() : 'en' ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page->title() ?> | <?= $site->title() ?></title>
  <meta name="description" content="<?= $page->description()->or($site->description()) ?>">
  <?= css('assets/css/style.css') ?>
</head>
<body>
  <header class="site-header">
    <div class="container">
      <a href="<?= $site->url() ?>" class="site-title"><?= $site->title() ?></a>
      <nav class="site-nav">
        <?php foreach ($site->children()->listed() as $item): ?>
          <a href="<?= $item->url() ?>"<?= $item->isActive() ? ' class="active"' : '' ?>>
            <?= $item->title() ?>
          </a>
        <?php endforeach ?>
      </nav>
    </div>
  </header>
  <main class="site-main">
    <div class="container">
