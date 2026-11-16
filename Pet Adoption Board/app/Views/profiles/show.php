<?php

    <?php foreach ($pets as $pet): ?>
        <div class="post-row row align-items-center">
            <div class="col-md-3">
                <?php if (!empty($pet["file_path"])): ?>
                    <img class="post-image" src="<?= BASE_URL . "/" . e($pet["file_path"]) ?>" alt="<?= e($pet["name"]) ?>">
                <?php endif; ?>
            </div>

            <div class="col-md-6 pet-details">
                <p><b>Name:</b> <?= e($pet["name"]) ?></p>
                <p><b>Type:</b> <?= e($pet["type"] ?? "") ?></p>
                <p><b>Age:</b> <?= e($pet["age"]) ?></p>
            </div>
            <div class="col-md-3 text-center">
                <a class="text-action" href="<?= BASE_URL ?>/profiles/show/<?= $pet["id"] ?>">Click here for more details</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>