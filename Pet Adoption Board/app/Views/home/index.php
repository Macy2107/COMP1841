<?php
/** @var int $availableCount */
/** @var array $waiting */
?>
<p class="hope-line">This website is the only hope for the lovely friends who are looking for a new life !</p>

<!-- .hero-image paints dogs.png as a CSS background, so it is an empty div -->
<div class="hero-image" role="img" aria-label="Dogs waiting for a new home"></div>

<div class="container home-content">
    <h1 class="help-title"><span><?= number_format((int)$availableCount) ?></span> pets are looking for your help !!!</h1>

    <p class="help-copy">
        If you found any abandoned pet and want to help or have any pet that you cannot
        manage to take care by yourself anymore, please fill out this form below here
    </p>

    <div class="row g-4 align-items-start justify-content-center">
        <div class="col-lg-8">
            <section class="submit-section">
                <?php include __DIR__ . "/../partials/pet_form.php"; ?>
            </section>
        </div>

        <div class="col-lg-4">
            <figure class="text-center m-0">
                <img class="lucy-image" src="<?= BASE_URL ?>/assets/images/cat.png" alt="Lucy, a rescued cat">
                <figcaption class="lucy-caption">
                    Lucy (5 years old)<br>
                    She has been adopted after 6 months
                </figcaption>
            </figure>
        </div>
    </div>

    <?php if (!empty($waiting)): ?>
        <h2 class="waiting-title">Others are waiting for a new home</h2>

        <div class="pet-gallery row g-4">
            <?php foreach ($waiting as $pet): ?>
                <div class="col-md-4">
                    <a class="gallery-card" href="<?= BASE_URL ?>/profiles/show/<?= (int)$pet["id"] ?>">
                        <?= media_html($pet["file_path"] ?? "", $pet["name"]) ?>
                        <span>Click here for more details</span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
