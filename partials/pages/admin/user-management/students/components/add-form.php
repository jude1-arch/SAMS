<?php
partials('drawers/right-side-drawer', ['drawerId' => 'addStudent', "width" => 'w-[350px]']);
?>
<form id="add-student-form" method="post" action="<?= BASE_URL ?>/api/admin/students" class="relative">
    <div class="flex -mx-2 gap-y-4 flex-wrap h-full">
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="id-number" class="text-neutral-700 font-bold">ID Number</label>
            <input class="border px-2 py-1 rounded-md bg-white" type="text" id="id-number" name="id-number" autocomplete="off" autofocus>
            <span id="id-number-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="first-name" class="text-neutral-700 font-bold">First Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="first-name" name="first-name" autocomplete="off" autofocus>
            <span id="first-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="middle-name" class="text-neutral-700 font-bold">Middle Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="middle-name" name="middle-name" autocomplete="off" autofocus>
            <span id="middle-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="last-name" class="text-neutral-700 font-bold">Last Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="last-name" name="last-name" autocomplete="off" autofocus>
            <span id="last-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="year-level" class="text-neutral-700 font-bold">Year Level</label>
            <select name="year-level" id="year-level" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="">
                <option value="" disabled selected>-- Select Year Level --</option>
                <option value="1st">1st Year</option>
                <option value="2nd">2nd Year</option>
                <option value="3rd">3rd Year</option>
                <option value="4th">4th Year</option>
                <option value="Graduate">Graduate</option>
            </select>
            <span id="year-level-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="campus" class="text-neutral-700 font-bold">Campus</label>
            <select name="campus" id="campus" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white disabled:opacity-50" value="">
                <option value="" disabled selected>-- Select Campus --</option>
                <?php foreach ($campuses as $campus): ?>
                    <option value="<?= $campus->id ?>"><?= $campus->name ?></option>
                <?php endforeach; ?>
            </select>
            <span id="campus-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="department" class="text-neutral-700 font-bold">Department</label>
            <select name="department" id="department" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white disabled:opacity-50" value="">
                <option value="" disabled selected>-- Select Department --</option>
            </select>
            <span id="department-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="program" class="text-neutral-700 font-bold">Program</label>
            <select name="program" id="program" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white disabled:opacity-50" value="">
                <option value="" disabled selected>-- Select Program --</option>
            </select>
            <span id="program-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-student-button" onclick="closeDrawer('adAStudent')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-student-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>
</div>
</div>