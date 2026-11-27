<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Workshop 4') ?></title>
  <link rel="stylesheet" href="<?= url('/css/style.css') ?>">
</head>
<body>
  <?php if (isset($_SESSION['user'])): ?>
    <?php require __DIR__ . '/partials/menu.php'; ?>
  <?php endif; ?>
  <main>
    <?= $content ?>
  </main>
</body>
</html>
