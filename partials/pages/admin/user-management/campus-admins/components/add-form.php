<?php
partials('drawers/right-side-drawer', ['drawerId' => 'addCampusAdmin', "width" => 'w-[350px]']);
?>
<form id="add-campus-admin-form" method="post" action="<?= BASE_URL ?>/api/admin/campus-admins" class="relative">
    <div class="flex -mx-2 gap-y-4 flex-wrap h-full">
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="first-name" class="text-neutral-700 font-bold">First Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="first-name" name="first-name" autocomplete="off" maxlength="30" autofocus>
            <span id="first-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="middle-name" class="text-neutral-700 font-bold">Middle Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="middle-name" name="middle-name" autocomplete="off" maxlength="30" autofocus>
            <span id="middle-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="last-name" class="text-neutral-700 font-bold">Last Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="last-name" name="last-name" autocomplete="off" autofocus maxlength="30">
            <span id="last-name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="campus" class="text-neutral-700 font-bold">Campus</label>
            <select name="campus" id="campus" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="">
                <option value="" disabled selected>-- Select Campus --</option>
                <?php foreach ($campuses as $campus): ?>
                    <option value="<?= $campus->id ?>"><?= $campus->name ?></option>
                <?php endforeach; ?>
            </select>
            <span id="campus-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="username" class="text-neutral-700 font-bold">Username</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="username" name="username" autocomplete="off" maxlength="45" autofocus>
            <span id="username-err" class="text-red-600"></span>
        </div>
        <div class="flex flex-col gap-1 w-full px-2">
            <label for="password" class="text-neutral-700 font-bold">Password</label>
            <div class="relative flex items-center">
                <input class="border pl-2 py-1 pr-[40px] rounded-md focus-visible:ring-4 w-full" type="password" id="password" name="password" maxlength="40" >
                <button id="show-password-button" class="absolute right-[1px] h-[32px] w-[32px] bg-slate-100 rounded-e-md" type="button" title="Show password"><i class="fi fi-rr-eye flex items-center justify-center"></i></button>
            </div>
            <span id="password-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-campus-admin-button" onclick="closeDrawer('addCampusAdmin')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-campus-admin-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>
</div>
</div>