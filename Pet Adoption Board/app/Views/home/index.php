<?php
/** @var int $availableCount */
/** @var array|false|null $adoptedStory */
/** @var array $waiting */
/** @var array $species */
/** @var array $errors */
/** @var array $old */
?>
<div class="home-content">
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

    <!-- Blank space: pets from the CRUD will be listed here later -->
    <div class="home-spacer"></div>
</div>