<div class="row justify-items-between w-full">
    <div class="row mb-3 col-md-10">
        <div class="col-md-3">
            <label for="typeFilter" class="form-label fw-bold">Type</label>
            <select id="typeFilter" class="form-select">
                <option value="">All Types</option>
                <option value="Academic" <?= $type_filter === 'Academic' ? 'selected' : '' ?>>Academic</option>
                <option value="Non-Academic" <?= $type_filter === 'Non-Academic' ? 'selected' : '' ?>>Non-Academic</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="offerFilter" class="form-label fw-bold">Offer</label>
            <select id="offerFilter" class="form-select">
                <option value="">All Offers</option>
                <option value="Public" <?= $offer_filter === 'Public' ? 'selected' : '' ?>>Public</option>
                <option value="Private" <?= $offer_filter === 'Private' ? 'selected' : '' ?>>Private</option>
            </select>
        </div>
        <?php if ($is_head_admin): ?>
            <div class="col-md-3">
                <label for="campusFilter" class="form-label fw-bold">Filter by Campus</label>
                <select id="campusFilter" class="form-select">
                    <option value="">All Campuses</option>
                    <?php foreach ($campuses as $campus): ?>
                        <option value="<?= $campus['ID'] ?>" <?= ($campus_filter == $campus['ID']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($campus['Campus']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
    </div>
    <?php if (!$is_head_admin): ?>
        <div class="col-md-2 row g-md-0 gx-sm-3"><?php partials("buttons/add-scholarship") ?></div>
    <?php endif ?>
</div>