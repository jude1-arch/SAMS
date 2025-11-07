<div class="h-auto relative">
    <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin'): ?>
        <div class="absolute z-50 top-2">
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
            <span>Filter by Department:</span>
            <select
                id="filterByDepartment"
                onchange="onChangeFilterByDepartment(this)"
                class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-max bg-white">
                <option value="">All Departments</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= htmlspecialchars($department->code) ?>">
                        <?= htmlspecialchars($department->code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>
    <div id="tbl-programs"></div>
</div>
<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/programs/components/add-form', ["csrfToken" => $csrfToken, "departments" => $departments]);
    partials('pages/admin/programs/components/edit-form', ["csrfToken" => $csrfToken, "departments" => $departments]);
}
?>