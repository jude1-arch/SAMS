<?php
partials('drawers/right-side-drawer', ['drawerId' => 'editStudent', "width" => 'w-[350px]']);
?>
<form id="edit-student-form" method="post" action="<?= BASE_URL ?>/api/admin/students" class="relative">
    <div class="flex -mx-2 gap-y-4 flex-wrap h-full">
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label class="text-neutral-700 font-bold">ID Number</label>
            <input id="e-id-number" class="border px-2 py-1 rounded-md bg-gray-100" type="text" disabled>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-first-name" class="text-neutral-700 font-bold">First Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="e-first-name" name="e-first-name" autocomplete="off" autofocus>
            <span id="e-first-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-middle-name" class="text-neutral-700 font-bold">Middle Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="e-middle-name" name="e-middle-name" autocomplete="off" autofocus>
            <span id="e-middle-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-last-name" class="text-neutral-700 font-bold">Last Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="e-last-name" name="e-last-name" autocomplete="off" autofocus>
            <span id="e-last-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-year-level" class="text-neutral-700 font-bold">Year Level</label>
            <select name="e-year-level" id="e-year-level" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="">
                <option value="" disabled selected>-- Select Year Level --</option>
                <option value="1st">1st Year</option>
                <option value="2nd">2nd Year</option>
                <option value="3rd">3rd Year</option>
                <option value="4th">4th Year</option>
                <option value="Graduate">Graduate</option>
            </select>
            <span id="e-year-level-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-campus" class="text-neutral-700 font-bold">Campus</label>
            <select name="e-campus" id="e-campus" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white disabled:opacity-50" value="">
                <?php if (session('user,role') == 'campus_admin'): ?>
                    <option value="<?= session('user,campus_id') ?>"><?= array_filter($campuses, fn($campus) => $campus->id == session('user,campus_id'))[0]->name ?></option>
                <?php else: ?>
                    <option value="" disabled selected>-- Select Campus --</option>
                    <?php foreach ($campuses as $campus): ?>
                        <option value="<?= $campus->id ?>"><?= $campus->name ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <span id="e-campus-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-department" class="text-neutral-700 font-bold">Department</label>
            <select name="e-department" id="e-department" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white disabled:opacity-50" value="">
                <option value="" disabled selected>-- Select Department --</option>
                <?php if (session('user,role') == 'campus_admin'): ?>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?= $department->id ?>"><?= $department->code ?></option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <span id="e-department-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="e-program" class="text-neutral-700 font-bold">Program</label>
            <select name="e-program" id="e-program" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white disabled:opacity-50" value="">
                <option value="" disabled selected>-- Select Program --</option>
            </select>
            <span id="e-program-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-student-button" onclick="closeDrawer('editStudent')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-student-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>
</div>
</div>