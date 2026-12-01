<?php
/** @var string $searchAction */
/** @var string|null $q */
?>
<form class="search-bar" method="get" action="<?= $searchAction ?>">
    <label>
        <input type="search" name="q" placeholder="Name, type, address..." value="<?= e($q ?? "") ?>">
    </label>
    <button type="submit" class="small-pill pill-sm">Search</button>
    <?php if (!empty($q)): ?>
        <a class="text-action" href="<?= $searchAction ?>">Clear</a>
    <?php endif; ?>
</form>
