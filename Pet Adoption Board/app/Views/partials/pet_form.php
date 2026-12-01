<?php
$action = $action ?? BASE_URL . "/myposts/create";
$button = $button ?? "Post";
$pet    = $pet    ?? [];
$images = $images ?? [];
if (!$images) { $images = [["file_path" => ""]]; }   // always show at least one link box

// Owner details come from the users table (edit page: passed as $users, otherwise read from $pet)
$users = $users ?? [
        "full_name" => $pet["full_name"] ?? "",
        "email"     => $pet["email"]     ?? "",
        "address"   => $pet["address"]   ?? "",
];
?>
<form method="post" action="<?= $action ?>" class="pet-submit-card">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2"><?= e($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($pet["id"]) && empty($users["email"]) && empty($error)): ?>
        <div class="alert alert-warning py-2">This pet has no owner yet. Fill in Owner Name, Email and Address, then save.</div>
    <?php endif; ?>
    <input type="hidden" name="id" value="<?= e($pet["id"] ?? "") ?>">

    <div class="row">
        <div class="col-md-6">
            <label class="compact-field">Pet Name
                <input type="text" name="name" required placeholder="Loaf, Cheese, Omelette..." value="<?= e($pet["name"] ?? "") ?>">
            </label>

            <label class="compact-field">Owner Name
                <input type="text" name="full_name" required placeholder="Your full name" value="<?= e($users["full_name"] ?? "") ?>">
            </label>

            <label class="compact-field">Pet Age
                <input type="text" name="age" required placeholder="weeks, months, days..." value="<?= e($pet["age"] ?? "") ?>">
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
                        <input type="text" name="images[]" placeholder="An image or video link"
                               value="<?= e($img["file_path"] ?? "") ?>">
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-6 d-flex flex-column">
            <label class="compact-field">Email
                <input type="email" name="email" required placeholder="Your email" value="<?= e($users["email"] ?? "") ?>">
            </label>

            <label class="compact-field">Address
                <input type="text" name="address" required placeholder="Your address" value="<?= e($users["address"] ?? "") ?>">
            </label>

            <label class="compact-field story-compact">Story
                <textarea name="story" required placeholder="Tell me more about the pet, is it vaccinated, how you find or rescue it ?"><?= e($pet["story"] ?? "") ?></textarea>
            </label>

            <div class="mt-auto text-end">
                <button type="submit" class="small-pill"><?= e($button) ?></button>
            </div>
        </div>
    </div>
</form>
