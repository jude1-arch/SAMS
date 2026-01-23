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
        <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin') : ?>
            <div class="flex flex-col">
                <label>Filter by Campus:</label>
                <select id="filterByCampus" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white filterByCampus" onchange="loadCollegesInDropdown(this.value); console.log(this.value);">
                    <option value="">All Campuses</option>
                    <?php foreach ($campuses as $campus) : ?>
                        <option value="<?= htmlspecialchars($campus->id) ?>">
                            <?= htmlspecialchars($campus->name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="flex flex-col" id="filterByDepartmentContainer" <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin'): ?>style="display: none;" <?php endif; ?>>
            <label>Filter by Department:</label>
            <select id="filterByDepartment" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white filterByDepartment" onchange="loadProgramsInDropdown(this.value, document.getElementById('filterByCampus').value); console.log(this.value);">
                <option value="">All Departments</option>
<<<<<<< HEAD
                <?php foreach ($departments as $department) : ?>
                    <option value="<?= htmlspecialchars($department->code) ?>">
=======
                <?php foreach ($departments as $department): ?>
                    <option value="<?= htmlspecialchars($department->code) ?>" data-id="<?= htmlspecialchars($department->id) ?>">
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
                        <?= htmlspecialchars($department->code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex flex-col" id="filterByProgramContainer" style="display: none;">
            <label>Filter by Program:</label>
            <select id="filterByProgram" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[250px] bg-white filterByProgram">
                <option value="">All Programs</option>
                <?php foreach ($programs as $program) : ?>
                    <option value="<?= htmlspecialchars($program->code) ?>">
                        <?= htmlspecialchars($program->code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div id="tbl-beneficiaries"></div>
</div>

<script>
    function loadCollegesInDropdown(campusID) {
        // If no campus selected, just clear department options
        const departmentSelect = document.querySelector(".filterByDepartment");
        departmentSelect.innerHTML = '<option value="">All Departments</option>';

        if (!campusID) return;

        fetch(`/project-csu/get-colleges.php?campusID=${campusID}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(college => {
                    const option = document.createElement("option");
                    option.value = college.code;
                    option.textContent = college.code;
                    console.log(option);
                    departmentSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error("AJAX Error:", error);
                alert("Failed to load colleges.");
            });
    }

    function loadProgramsInDropdown(departmentCode, campusID) {
        // If no campus selected, just clear department options
        const programSelect = document.querySelector(".filterByProgram");
        programSelect.innerHTML = '<option value="">All Programs</option>';

        if (!departmentCode) return;

        fetch(`/project-csu/get-programs.php?departmentCode=${departmentCode}&campusID=${campusID}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(program => {
                    const option = document.createElement("option");
                    option.value = program.code;
                    option.textContent = program.code;
                    console.log(option);
                    programSelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error("AJAX Error:", error);
                alert("Failed to load programs.");
            });
    }
</script>

<?php
partials('pages/admin/beneficiaries/components/view-detail');
?>