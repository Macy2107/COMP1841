<?php
/** @var array $pet */
$action = BASE_URL . "/myposts/edit/" . $pet["id"];
$button = "Save";
?>
<div class="container py-4">
    <h1>Edit pet</h1>
    <?php include __DIR__ . "/../partials/pet_form.php"; ?>
</div>