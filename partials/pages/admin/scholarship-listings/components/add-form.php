<?php
partials('drawers/right-side-drawer', ['drawerId' => 'addScholarship', "width" => 'w-[550px]']);
?>
<form id="add-scholarship-form" method="post" action="<?= BASE_URL ?>/api/admin/scholarships" class="relative">
    <div class="flex -mx-2 gap-y-4 flex-wrap h-full">
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="name" class="text-neutral-700 font-bold">Scholarship Name</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="name" name="name" autocomplete="off" maxlength="70">
            <span id="name-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-1/2 px-2 flex flex-col gap-1">
            <label for="type" class="text-neutral-700 font-bold">Type</label>
            <select name="type" id="type" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="">
                <option value="" disabled selected>-- Select Type --</option>
                <option value="Academic">Academic</option>
                <option value="Non-Academic">Non-Academic</option>
            </select>
            <span id="type-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-1/2 px-2 flex flex-col gap-1">
            <label for="offer-type" class="text-neutral-700 font-bold">Funding</label>
            <select name="offer-type" id="offer-type" class="border p-2 rounded-md focus-visible:ring-4 focus:ring-4 w-full bg-white" value="">
                <option value="" disabled selected>-- Select Funding --</option>
                <option value="Inhouse">Inhouse</option>
                <option value="Local-Government">Local-Government</option>
                <option value="Local-Private">Local-Private</option>
                <option value="International">International</option>
            </select>
            <span id="offer-type-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="description" class="text-neutral-700 font-bold">Description</label>
            <textarea class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full resize-none" name="description" id="description" rows="3"></textarea>
            <span id="description-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="details" class="text-neutral-700 font-bold">Details</label>
            <textarea class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full resize-none" name="details" id="details" rows="3"></textarea>
            <span id="details-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2">
            <label>Requirements</label>
            <div id="requirementsContainer" class="flex flex-wrap gap-y-2">
                <div class="mb-2 w-full flex flex-col gap-1">
                    <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" name="requirements" autocomplete="off" maxlength="50">
                    <span id="requirements-1-err" class="text-red-600"></span>
                </div>
            </div>
            <button id="add-requirement-button" type="button" class="flex items-center justify-center gap-2 border border-green-600 text-green-600 px-4 w-max rounded-md hover:bg-green-500 hover:text-white hover:shadow-md duration-150"><i class="fi fi-tr-add pt-1"></i> Add Requirement</button>
        </div>
        <div class="mb-2 w-full px-2">
            <div class="form-check">
                <input type="checkbox" id="is-renewable" name="is-renewable">
                <label for="is-renewable">
                    Renewable
                    <small class="text-neutral-500 block mt-1">(Students can reapply for this scholarship in the next cycle if eligible)</small>
                </label>
            </div>
        </div>
        <div class="mb-2 w-full px-2">
            <div class="form-check">
                <input type="checkbox" id="is-exclusive" name="is-exclusive">
                <label for="is-exclusive">
                    Exclusive Application
                    <small class="text-neutral-500 block mt-1">(Students cannot apply to any other scholarship once they apply to this one)</small>
                </label>
            </div>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="deadline" class="text-neutral-700 font-bold">Deadline</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="date" min="<?= date('Y-m-d') ?>" id="deadline" name="deadline" autocomplete="off" value="<?= date('Y-m-d') ?>">
            <span id="deadline-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="amount" class="text-neutral-700 font-bold">Amount</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="amount" name="amount" autocomplete="off" maxlength="15">
            <span id="amount-err" class="text-red-600"></span>
        </div>
        <div class="mb-2 w-full px-2 flex flex-col gap-1">
            <label for="sponsor" class="text-neutral-700 font-bold">Sponsor</label>
            <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" id="sponsor" name="sponsor" autocomplete="off" maxlength="50">
            <span id="sponsor-err" class="text-red-600"></span>
        </div>
    </div>
    <input type="hidden" value="<?= $csrfToken ?? "" ?>" name="_csrf_token">
    <div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
        <button id="cancel-scholarship-button" onclick="closeDrawer('addScholarship')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Cancel</button>
        <button id="save-scholarship-button" class="flex items-center justify-center gap-2 bg-green-600 text-white py-2 px-4 w-full rounded-md hover:bg-green-500 hover:shadow-md duration-150" type="submit"><i class="fi fi-rr-disk pt-1"></i> Save</button>
    </div>
</form>
</div>
</div>