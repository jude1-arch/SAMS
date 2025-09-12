<?php
partials('drawers/right-side-drawer', ['drawerId' => 'viewApplication', "width" => 'w-[550px]']);
?>
<div class="flex -mx-2 gap-y-4 flex-wrap h-full">
    <?php if (session('user,role') !== 'campus_admin'): ?>
        <div class="mb-2 w-1/2 px-2">
            <label>Campus</label>
            <div data-type="display-input" id="v-campus" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
        </div>
    <?php endif ?>
</div>
<div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
    <button onclick="closeDrawer('viewApplication')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Close</button>
</div>
</div>
</div>