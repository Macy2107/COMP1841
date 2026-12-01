<?php
/** @var array $pets */
/** @var string $q */
$searchAction = BASE_URL . "/profiles";
?>
<div class="container py-4">
    <div class="posts-head col-lg-8">
        <?php include __DIR__ . "/../partials/search_bar.php"; ?>
    </div>

    <?php if (!$pets): ?>
        <p class="empty-message"><?= $q !== "" ? "No pets match “" . e($q) . "”." : "No pets yet." ?></p>
    <?php endif; ?>

    <div class="pet-gallery row g-7">
        <?php foreach ($pets as $pet): ?>
            <div class="col-md-4">
                <a class="gallery-card" href="<?= BASE_URL ?>/profiles/show/<?= (int)$pet["id"] ?>">
                    <?= media_html($pet["file_path"] ?? "", $pet["name"]) ?>
                    <span><?= e($pet["name"]) ?> (<?= e($pet["species_type"] ?? "") ?>)</span>
                    <small>Click here for more details</small>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
