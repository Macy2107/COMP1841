<?php /** @var array $pets */ ?>
<div class="container posts-page">

    <div class="posts-head">
        <h1>My Pet Posts</h1>
        <a class="small-pill pill-sm" href="<?= BASE_URL ?>/myposts/create">+ Add New Pet Post</a>
    </div>

    <?php if (!$pets): ?>
        <p class="empty-message">You have no pet posts yet.</p>
    <?php endif; ?>

    <?php foreach ($pets as $pet): ?>
        <div class="post-row row align-items-center g-3">
