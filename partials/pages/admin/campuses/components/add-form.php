<?php
partials('drawers/right-side-drawer', ['drawerId' => 'addCampus']);
?>
<form id="add-campus-form" method="post" action="<?= BASE_URL ?>/api/admin/campuses" class="relative">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-1 w-full">
            <label for="name" class="text-neutral-700 font-bold">Campus Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="name" name="name" autocomplete="off" autofocus placeholder="e.g. Andrews Campus" maxlength="30">
            <span id="name-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full">
            <label for="address" class="text-neutral-700 font-bold">Campus Address</label>
            <textarea class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full resize-none" name="address" id="address" rows="3" placeholder="e.g. Caritan Sur, Tuguegarao City, Cagayan 3500" maxlength="50"></textarea>
            <span id="address-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-campus-button" onclick="closeDrawer('addCampus')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-campus-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>
</div>
</div>