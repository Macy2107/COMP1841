<?php
/** @var array $pets */
/** @var string $q */
$searchAction = BASE_URL . "/myposts";
?>
<div class="container posts-page">

    <div class="posts-head">
        <?php include __DIR__ . "/../partials/search_bar.php"; ?>
        <a class="small-pill pill-sm" href="<?= BASE_URL ?>/myposts/create">+ Add New Pet Post</a>
    </div>

    <?php if (!$pets): ?>
        <p class="empty-message"><?= $q !== "" ? "No pets match “" . e($q) . "”." : "You have no pet posts yet." ?></p>
    <?php endif; ?>

    <?php foreach ($pets as $pet): ?>
        <div class="post-row row align-items-center g-3">

            <div class="col-md-3">
                <?php $media = media_html($pet["file_path"] ?? "", $pet["name"]); ?>
                <?= $media !== "" ? $media : '<div class="post-placeholder">No image</div>' ?>
            </div>

            <div class="col-md-6 pet-details">
                <p><b>Name:</b> <?= e($pet["name"]) ?></p>
                <p><b>Species:</b> <?= e($pet["species_name"] ?? "") ?></p>
                <p><b>Age:</b> <?= e($pet["age"]) ?></p>
                <p><b>Gender:</b> <?= e($pet["gender"]) ?></p>
                <p><b>Status:</b> <?= e(ucfirst($pet["status"])) ?></p>
            </div>

            <div class="col-md-3 post-controls">
                <a class="small-pill pill-sm" href="<?= BASE_URL ?>/myposts/edit/<?= (int)$pet["id"] ?>">Edit</a>

                <form method="post" action="<?= BASE_URL ?>/myposts/delete"
                      onsubmit="return confirm('Delete this post?')">
                    <input type="hidden" name="id" value="<?= (int)$pet["id"] ?>">
                    <button type="submit" class="small-pill pill-sm pill-danger">Delete</button>
                </form>
            </div>

        </div>
    <?php endforeach; ?>
</div>
