<?php $title = "My's Pet Adoption Board"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=htmlspecialchars($title, ENT_QUOTES, 'UTF-8')?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Added: Google Font for Ubuntu Mono Sans-->
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu+Sans+Mono:wght@400;500;700&amp;display=swap" rel="stylesheet">
    <body>
    <?php require __DIR__ . '/partials/header.php/'?>
     <main class='site-main'>
         <?php require __DIR__ . '/partials/main.php/'?>
    <?php require __DIR__ . '/partials/footer.php/'?>
    </body>
</head>
</html>