<?php
partials('drawers/right-side-drawer', ['drawerId' => 'addProgram']);
?>
<form id="add-program-form" method="post" action="<?= BASE_URL ?>/api/admin/programs" class="relative">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1 w-full">
            <label for="department" class="text-neutral-700 font-bold">Department</label>
            <select name="department" id="department" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="">
                <option value="" disabled selected>-- Select Department --</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?= $dept->id ?>"><?= $dept->code ?></option>
                <?php endforeach ?>
            </select>
            <span id="department-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="code" class="text-neutral-700 font-bold">Program Code</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="code" name="code" autocomplete="off" autofocus placeholder="e.g. BSIT" maxlength="10">
            <span id="code-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="description" class="text-neutral-700 font-bold">Program Description</label>
            <textarea class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full resize-none" name="description" id="description" rows="3" placeholder="e.g. Bachelor of Science in Information Technology" maxlength="50"></textarea>
            <span id="description-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-program-button" onclick="closeDrawer('addProgram')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-program-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>
</div>
</div>