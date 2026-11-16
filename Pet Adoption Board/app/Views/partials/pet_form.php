<?php /** @var array $title */ ?>
<?php /** @var array $action */ ?>
<?php /** @var array $species */ ?>
<?php /** @var array $button */ ?>
<h1><?= e($title) ?></h1>
<form method="post" action="<?= $action ?>" class="form">
    <input type="hidden" name="id" value="<?= e($pet["id"] ?? "") ?>">

    <label>Name <input type="text" name="name" required value="<?= e($pet["name"] ?? "") ?>"></label>
    <label>Age <input type="text" name="age" value="<?= e($pet["age"] ?? "") ?>"></label>

    <label>Type
        <select name="species_id">
            <?php foreach ($species as $s): ?>
                <option value="<?= $s["species_id"] ?>"
                    <?= ($pet["species_id"] ?? "") == $s["species_id"] ? "selected" : "" ?>>
                    <?= e($s["species_type"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Gender
        <select name="gender">
            <option value="Male"   <?= ($pet["gender"] ?? "") === "Male" ? "selected" : "" ?>>Male</option>
            <option value="Female" <?= ($pet["gender"] ?? "") === "Female" ? "selected" : "" ?>>Female</option>
        </select>
    </label>
