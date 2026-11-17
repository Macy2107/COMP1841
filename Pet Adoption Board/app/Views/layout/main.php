<?php /** @var array $output */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? "Pet Adoption Board") ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Ubuntu+Sans+Mono&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/index.css">
</head>
<body>
<div class="app-shell">
    <?php include __DIR__ . "/../partials/header.php"; ?>
    <main><?= $output ?></main>
    <?php include __DIR__ . "/../partials/footer.php"; ?>
</div>
</body>
</html>