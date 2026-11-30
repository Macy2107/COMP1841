<?php
/** @var array $pet */
/** @var array $images */
/** @var int|null $prevId */
/** @var int|null $nextId */
$first  = array_shift($images);   // first image big, the rest as thumbnails
$adopted = ($pet["status"] ?? "") === "adopted";
?>
<div class="container profile-page">
    <div class="profile-card">
        <div class="row g-4">

            <div class="col-lg-6">
                <?php if ($first): ?>
                    <?= media_html($first["file_path"], $pet["name"], "profile-image") ?>
                <?php else: ?>
                    <div class="post-placeholder">No image</div>
                <?php endif; ?>

                <!-- Image thumbnail -->
                <?php if ($images): ?>
                    <div class="profile-thumbs">
                        <?php foreach ($images as $img): ?>
                            <?= media_html($img["file_path"], $pet["name"], "thumb-image") ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pet["created_at"])): ?>
                    <p class="created-date">Posted on <?= e(date("d M Y", strtotime($pet["created_at"]))) ?></p>
                <?php endif; ?>
            </div>

            <div class="col-lg-6 row-gap-5">
                <label class="profile-field"><span>Name</span>
                    <input type="text" readonly value="<?= e($pet["name"]) ?>"></label>
                <label class="profile-field"><span>Owner</span>
                    <input type="text" readonly value="<?= e($users["full_name"])?>"></label>
                <label class="profile-field"><span>Type</span>
                    <input type="text" readonly value="<?= e($pet["species_name"] ?? "") ?>"></label>
                <label class="profile-field"><span>Age</span>
                    <input type="text" readonly value="<?= e($pet["age"]) ?>"></label>
                <label class="profile-field"><span>Gender</span>
                    <input type="text" readonly value="<?= e($pet["gender"]) ?>"></label>
                <label class="profile-field"><span>Status</span>
                    <input type="text" readonly value="<?= e(ucfirst($pet["status"])) ?>"></label>
                <label class="profile-field"><span>Email</span>
                    <input type="text" readonly value="<?= e($users["email"] ?? "") ?>"></label>
                <label class="profile-field"><span>Address</span>
                    <input type="text" readonly value="<?= e($users["address"] ?? "") ?>"></label>
                <label class="profile-field"><span>Story</span>
                    <textarea readonly><?= e($pet["story"] ?? "") ?></textarea></label>
            </div>

        </div>

        <div class="profile-actions">
            <?php if ($prevId): ?>
                <a class="text-action" href="<?= BASE_URL ?>/profiles/show/<?= (int)$prevId ?>">click to previous profile</a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/profiles/adopt" class="m-0">
                <input type="hidden" name="id" value="<?= (int)$pet["id"] ?>">
                <button type="submit" class="adopt-btn" <?= $adopted ? "disabled" : "" ?>>
                    <?= $adopted ? "Adopted" : "Adopt" ?>
                </button>
            </form>

            <?php if ($nextId): ?>
                <a class="text-action" href="<?= BASE_URL ?>/profiles/show/<?= (int)$nextId ?>">click to next profile</a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>
        </div>
    </div>
<div class="profile-actions">
    <?php if ($prevId): ?>
        <a class="text-action" href="<?= BASE_URL ?>/profiles/show/<?= (int)$prevId ?>">click to previous profile</a>
    <?php else: ?>
        <span></span>
    <?php endif; ?>

    <form class="adopt-btn" method="post"
          action="<?= BASE_URL ?>/profiles/adopt/<?= (int)$pet['id'] ?>">
        <button type="submit">Adopt</button>
    </form>

    <?php if ($nextId): ?>
        <a class="text-action" href="<?= BASE_URL ?>/profiles/show/<?= (int)$nextId ?>">click to next profile</a>
    <?php else: ?>
        <span></span>
    <?php endif; ?>
</div>
<div class="profile-actions">
    <?php if ($prevId): ?>
        <a class="text-action" style="margin-left: auto; margin-right: 35px;" href="<?= BASE_URL ?>/profiles/show/<?= (int)$prevId ?>">    Click to previous profile</a>
    <?php endif; ?>
