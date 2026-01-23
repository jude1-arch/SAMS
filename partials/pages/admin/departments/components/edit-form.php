<?php
partials('drawers/right-side-drawer', ['drawerId' => 'editDepartment']);
?>
<form id="edit-department-form" action="<?= BASE_URL ?>/api/admin/departments" class="relative">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1 w-full">
            <label for="e-code" class="text-neutral-700 font-bold">Department Code</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="e-code" name="e-code" autocomplete="off" autofocus placeholder="e.g. CICS" maxlength="10">
            <span id="e-code-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="e-description" class="text-neutral-700 font-bold">Department Description</label>
            <textarea class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full resize-none" name="e-description" id="e-description" rows="3" placeholder="e.g. College of Information and Computing Sciences" maxlength="50"></textarea>
            <span id="e-description-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-update-department-button" onclick="closeDrawer('editDepartment')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="update-department-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Update</button>
    </div>
</form>
</div>
</div>