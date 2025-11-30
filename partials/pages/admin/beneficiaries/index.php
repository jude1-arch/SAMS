<div class="h-auto relative">
    <div class="flex gap-8 mb-4 items-center mt-6 relative flex-wrap">
        <div class="flex flex-col">
            <label>Filter by Application Type:</label>
            <select
                id="filterByApplicationType"
                class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white">
                <option value="">All Application Types</option>
                <option value="0">New Application</option>
                <option value="1">Renewal Application</option>
            </select>
        </div>
        <div class="flex flex-col">
            <label>Filter by Scholarship:</label>
            <select
                id="filterByScholarship"
                class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[400px] bg-white">
                <option value="">All Scholarships</option>
                <?php foreach ($scholarships as $scholarship): ?>
                    <option value="<?= htmlspecialchars($scholarship['id']) ?>">
                        <?= htmlspecialchars($scholarship['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin'): ?>
            <div class="flex flex-col">
                <label>Filter by Campus:</label>
                <select
                    id="filterByCampus"
                    class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white">
                    <option value="">All Campuses</option>
                    <?php foreach ($campuses as $campus): ?>
                        <option value="<?= htmlspecialchars($campus->id) ?>">
                            <?= htmlspecialchars($campus->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="flex flex-col" id="filterByDepartmentContainer" <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin'): ?>style="display: none;" <?php endif; ?>>
            <label>Filter by Department:</label>
            <select
                id="filterByDepartment"
                class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white">
                <option value="">All Departments</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= htmlspecialchars($department->code) ?>" data-id="<?= htmlspecialchars($department->id) ?>">
                        <?= htmlspecialchars($department->code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex flex-col" id="filterByProgramContainer" style="display: none;">
            <label>Filter by Program:</label>
            <select
                id="filterByProgram"
                class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white">
                <option value="">All Programs</option>
                <?php foreach ($programs as $program): ?>
                    <option value="<?= htmlspecialchars($program->code) ?>">
                        <?= htmlspecialchars($program->code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div id="tbl-beneficiaries"></div>
</div>
<?php
partials('pages/admin/beneficiaries/components/view-detail');
?>