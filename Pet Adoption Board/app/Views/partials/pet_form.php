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

            <label class="compact-field upload-field">Images/Videos
                <input type="text" name="image" placeholder="Paste an image link (https://...)"
                       value="<?= e($image["file_path"] ?? "") ?>">
            </label>
        </div>

        <div class="col-md-6 d-flex flex-column">
            <label class="compact-field">Email
                <input type="email" name="email" required value="<?= e($pet["email"] ?? "") ?>">
            </label>

            <label class="compact-field">Address
                <input type="text" name="address" value="<?= e($pet["address"] ?? "") ?>">
            </label>

            <label class="compact-field story-compact">Story
                <textarea name="story"><?= e($pet["story"] ?? "") ?></textarea>
            </label>

            <div class="mt-auto text-end">
                <button type="submit" class="small-pill"><?= e($button) ?></button>
            </div>
        </div>
    </div>
</form>