<?php /** @var array $pet */ ?>
<?php // edit.php
$action = BASE_URL . "/myposts/edit/" . $pet["id"];
$button = "Delete";

include __DIR__ . "/../partials/pet_form.php";