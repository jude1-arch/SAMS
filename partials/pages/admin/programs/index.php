<div class="h-auto relative">
    <?php if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin'): ?>
        <div class="absolute z-50 top-2">
            <span>Filter by Campus:</span>
             <select id="filterByCampus" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[145px] bg-white filterByCampus" onchange="loadCollegesInDropdown(this.value); console.log(this.value);">
                <option value="">All Campuses</option>
                <?php foreach ($campuses as $campus): ?>
                    <option value="<?= htmlspecialchars($campus->id) ?>">
                        <?= htmlspecialchars($campus->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span>Filter by Department:</span>
            <select id="filterByDepartment" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-[170px] bg-white filterByDepartment" onchange="loadProgramsInDropdown(this.value, document.getElementById('filterByCampus').value); console.log(this.value);">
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
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/programs/components/add-form', ["csrfToken" => $csrfToken, "departments" => $departments]);
    partials('pages/admin/programs/components/edit-form', ["csrfToken" => $csrfToken, "departments" => $departments]);
}
?>