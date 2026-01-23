<?php
partials('drawers/right-side-drawer', ['drawerId' => 'addSemester']);
?>
<form id="add-semester-form" method="post" action="<?= BASE_URL ?>/api/admin/semesters" class="relative">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1 w-full">
            <label for="semester" class="text-neutral-700 font-bold">Semester</label>
            <select name="semester" id="semester" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4  bg-white"style="width: 190px;"  value="">
                <option value="" disabled selected>-- Select Semester --</option>
                <option value="1st">1st</option>
                <option value="2nd">2nd</option>
                <option value="Summer">Summer</option>
            </select>
            <span id="semester-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="start-year" class="text-neutral-700 font-bold">Start Year</label>
            <select name="start-year" id="start-year" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 bg-white" style="width:190px;" value="">
                <option value="" disabled selected>-- Select Start Year --</option>
                <?php foreach ($years as $year): ?>
                    <option value="<?= $year ?>"><?= $year ?></option>
                <?php endforeach ?>
            </select>
            <span id="start-year-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="end-year" class="text-neutral-700 font-bold">End Year</label>
            <select name="end-year" id="end-year" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4  bg-white" style="width:190px;" value="">
                <option value="" disabled selected>-- Select End Year --</option>
                <?php foreach ($years as $year): ?>
                    <option value="<?= $year ?>"><?= $year ?></option>
                <?php endforeach ?>
            </select>
            <span id="end-year-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-semester-button" onclick="closeDrawer('addSemester')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-semester-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>

<script>
   document.addEventListener('DOMContentLoaded', function() {
    const startYearSelect = document.getElementById('start-year');
    const endYearSelect = document.getElementById('end-year');

    // Function to update the end year based on the selected start year
    function updateEndYear() {
        const startYear = parseInt(startYearSelect.value);

        if (startYear) {
            // Calculate the end year
            const endYear = startYear + 1;

            // Clear any previously selected options in the end-year dropdown
            endYearSelect.innerHTML = '<option value="" disabled selected>-- Select End Year --</option>';

            // Dynamically add the new end year option
            const option = document.createElement('option');
            option.value = endYear;
            option.textContent = endYear;
            endYearSelect.appendChild(option);

            // Optionally select the new end year if you want it preselected
            endYearSelect.value = endYear;
        } else {
            // If no start year is selected, reset the end-year dropdown
            endYearSelect.innerHTML = '<option value="" disabled selected>-- Select End Year --</option>';
        }
    }

    // Pre-fill the end-year when the page loads, based on the selected start year
    updateEndYear();

    // Update end year whenever the start year is changed
    startYearSelect.addEventListener('change', updateEndYear);
});

</script>

</div>
</div>