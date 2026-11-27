<?php
$action = $action ?? BASE_URL . "/myposts/create";
$button = $button ?? "Post";
$pet    = $pet    ?? [];
$images = $images ?? [];
if (!$images) { $images = [["file_path" => ""]]; }   // always show at least one link box
?>
<form method="post" action="<?= $action ?>" class="pet-submit-card">
    <input type="hidden" name="id" value="<?= e($pet["id"] ?? "") ?>">

    <div class="row">
        <div class="col-md-6">
            <label class="compact-field">Name
                <input type="text" name="name" required value="<?= e($pet["name"] ?? "") ?>">
            </label>

            <label class="compact-field">Age
                <input type="text" name="age" value="<?= e($pet["age"] ?? "") ?>">
            </label>

            <label class="compact-field">Type
                <input type="text" name="type" required placeholder="Dog, cat, hamster..." value="<?= e($pet["species_name"] ?? "") ?>">
            </label>

            <label class="compact-field">Gender
                <select name="gender">
                    <option value="Male"   <?= strtolower($pet["gender"] ?? "") === "male" ? "selected" : "" ?>>Male</option>
                    <option value="Female" <?= strtolower($pet["gender"] ?? "") === "female" ? "selected" : "" ?>>Female</option>
                </select>
            </label>

            <!-- One box per image/video link; the button adds more -->
            <div class="image-list">
                <?php foreach ($images as $img): ?>
                    <label class="compact-field upload-field">
                        <span class="lbl">Images/Videos</span>
                        <input type="text" name="images[]" placeholder="Paste an image or video link"
                               value="<?= e($img["file_path"] ?? "") ?>">
                    </label>
                <?php endforeach; ?>
            </div>
            <button type="button" class="link-add">+ Add another link</button>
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
