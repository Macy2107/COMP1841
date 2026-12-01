<?php $title = 'Donate'; ?>

<!-- changed: align-items-center -> align-items-start -->
<section class="donate-hero row g-4 align-items-start">
    <!-- changed: removed the nested row/g-4/align/justify classes and the duplicate shelter-image class -->
    <div class="col-md-6">
        <img class="shelter-image" src="<?= BASE_URL ?>/assets/images/rescue.png"
             alt="A volunteer comforting rescued dogs">
    </div>

    <div class="col-md-6 donate-content">
        <h1 class="text-action">Actions louder than words</h1>
        <p class="text-action">If you want to become a part of our team, donate now ! 👇</p>

        <div class="col-lg-6 qr-image">
            <img src="<?= BASE_URL ?>/assets/images/qr.png" alt="QR code to donate">
        </div>
    </div>
</section>

<section class="social-row">
    <h2>Social networks</h2>
    <ul class="social-list">
        <li>
            <img src="<?= BASE_URL ?>/assets/icons/97563.svg" alt="" width="24" height="24">
            <a href="https://www.linkedin.com/in/hai-my-bui-huynh-754615392/" rel="noopener">My LinkedIn</a>
        </li>
        <li>
            <img src="<?= BASE_URL ?>/assets/icons/3e4ed.svg" alt="" width="24" height="24">
            <a href="https://github.com/Macy2107" rel="noopener">My GitHub</a>
        </li>
    </ul>
</section>