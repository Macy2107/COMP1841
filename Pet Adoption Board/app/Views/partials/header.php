<?php $current = explode("/", trim($_GET["url"] ?? "home", "/"))[0]; ?>
<header class="site-header">
    <nav class="nav-grid">
        <a class="nav-link-custom <?= $current === "home" ? "active" : "" ?>" href="<?= BASE_URL ?>/home">Homepage</a>
        <a class="nav-link-custom <?= $current === "myposts" ? "active" : "" ?>" href="<?= BASE_URL ?>/myposts">My Posts</a>
        <a class="nav-link-custom <?= $current === "profiles" ? "active" : "" ?>" href="<?= BASE_URL ?>/profiles">Pet profiles</a>
        <a class="adopt-btn" href="<?= BASE_URL ?>/home/donate">Donate</a>
    </nav>
</header>