<?php
/** @var string $title */
/** @var string $message */
?>
<div class="container py-4">
    <h2><?= e($title ?? "Error") ?></h2>
    <p style="color:#a33;"><?= e($message ?? "") ?></p>
</div>