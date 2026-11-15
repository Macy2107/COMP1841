<?php

$navLinks = [
['label' => 'Homepage',     'href' => '/',         'key' => ''],
['label' => 'My Posts',     'href' => '/myposts',  'key' => 'myposts'],
['label' => 'Pet profiles', 'href' => '/profiles', 'key' => 'profiles'],
];
?>

<header class="site-header">
    <nav class="nav" aria-label="Main">
        <?php foreach ($navLinks as $link): ?>
            <?php $isActive = ($section === $link['key']); ?>
            <a class="nav-link<?= $isActive ? ' is-active' : '' ?>"
               href="<?= $link['href'] ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= $link['label'] ?></a>
        <?php endforeach; ?>

        <a class="btn-donate<?= $section === 'donate' ? ' is-active' : '' ?>"
           href="/donate"<?= $section === 'donate' ? ' aria-current="page"' : '' ?>>Donate</a>
    </nav>
</header>