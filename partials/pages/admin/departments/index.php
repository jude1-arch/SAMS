<div class="h-auto relative">
    <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin'): ?>
        <div id="department-filters-container" class="absolute z-50 top-2">
            <span>Filter by Campus:</span>
            <select
                id="filterByCampus"
                onchange="onChangeFilterByCampus(this)"
                class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-max bg-white">
                <option value="">All Campuses</option>
                <?php foreach ($campuses as $campus): ?>
                    <option value="<?= htmlspecialchars($campus->id) ?>">
                        <?= htmlspecialchars($campus->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <div id="tbl-departments"></div>
</div>

<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/departments/components/add-form', ["csrfToken" => $csrfToken]);
    partials('pages/admin/departments/components/edit-form', ["csrfToken" => $csrfToken]);
}
?>