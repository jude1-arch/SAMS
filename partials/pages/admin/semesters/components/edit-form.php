<?php
partials('drawers/right-side-drawer', ['drawerId' => 'editSemester']);
?>
<form id="edit-semester-form" action="<?= BASE_URL ?>/api/admin/semesters" class="relative">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1 w-full">
            <label for="e-semester" class="text-neutral-700 font-bold">Semester</label>
            <select name="e-semester" id="e-semester" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4  bg-white" style="width: 80px;" value="">
                <option value="" disabled selected>-- Select Semester --</option>
                <option value="1st">1st</option>
                <option value="2nd">2nd</option>
                <option value="Summer">Summer</option>
            </select>
            <span id="e-semester-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="e-start-year" class="text-neutral-700 font-bold">Start Year</label>
            <select name="e-start-year" id="e-start-year" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4  bg-white" style="width: 120px;" value="">
                <option value="" disabled selected>-- Select Start Year --</option>
                <?php foreach ($years as $year): ?>
                    <option value="<?= $year ?>"><?= $year ?></option>
                <?php endforeach ?>
            </select>
            <span id="e-start-year-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="e-end-year" class="text-neutral-700 font-bold">End Year</label>
            <select name="e-end-year" id="e-end-year" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4  bg-white" style="width: 120px;" disabled>
                <option value="" disabled selected>-- Select End Year --</option>
                <!-- End Year will be dynamically updated -->
            </select>
            <span id="e-end-year-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-update-semester-button" onclick="closeDrawer('editSemester')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="update-semester-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Update</button>
    </div>
</form>

<!-- JavaScript to dynamically update End Year -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startYearSelect = document.getElementById('e-start-year');
    const endYearSelect = document.getElementById('e-end-year');

    // Function to update the end year based on the selected start year
    function updateEndYear() {
        const startYear = parseInt(startYearSelect.value);

        if (startYear) {
            // Calculate the end year (startYear + 1)
            const endYear = startYear + 1;

            // Enable the end-year select field and add the calculated end year option
            endYearSelect.disabled = false; // Enable the end-year dropdown
            endYearSelect.innerHTML = `<option value="" disabled selected>-- Select End Year --</option>`; // Reset options

            // Dynamically add the new end year option
            const option = document.createElement('option');
            option.value = endYear;
            option.textContent = endYear;
            endYearSelect.appendChild(option);

            // Optionally select the new end year if you want it preselected
            endYearSelect.value = endYear;
        } else {
            // Reset the end year field if no start year is selected
            endYearSelect.disabled = true; // Disable the end-year dropdown
            endYearSelect.innerHTML = '<option value="" disabled selected>-- Select End Year --</option>';
        }
    }

    // Update the end-year whenever the start-year is changed
    startYearSelect.addEventListener('change', updateEndYear);

    // Pre-fill the end-year when the page loads, based on the selected start year
    updateEndYear();
});
</script>

</div>
</div>
