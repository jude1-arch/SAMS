<?php
partials('drawers/right-side-drawer', ['drawerId' => 'viewScholarship', "width" => 'w-[550px]']);
?>
<div class="flex -mx-2 gap-y-4 flex-wrap h-full">
    <?php if (session('user,role') !== 'campus_admin'): ?>
        <div class="mb-2 w-1/2 px-2">
            <label>Campus</label>
            <div data-type="display-input" id="v-campus" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
        </div>
    <?php endif ?>
    <div class="mb-2 w-full px-2">
        <label>Scholarship Name</label>
        <div data-type="display-input" id="v-sname" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Type</label>
        <div data-type="display-input" id="v-stype" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Offer Type</label>
        <div data-type="display-input" id="v-soffer" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-full px-2">
        <label>Description</label>
        <div data-type="display-input" id="v-description" class="bg-gray-200 min-h-[34px] h-max w-full rounded py-1 px-2"></div>
    </div>
    <div class="mb-2 w-full px-2">
        <label>Details</label>
        <div data-type="display-input" id="v-details" class="bg-gray-200 min-h-[34px] h-max w-full rounded py-1 px-2"></div>
    </div>
    <div class="mb-2 w-full px-2">
        <label>Requirements</label>
        <div data-type="display-input" id="viewRequirementsContainer" class="flex flex-wrap gap-y-2">
        </div>
    </div>
    <div class="mb-2 w-full px-2">
        <div class="form-check">
            <input data-type="display-input" class="form-check-input" type="checkbox" id="v-renewable" disabled>
            <label class="form-check-label">
                Renewable
                <small class="text-neutral-500 block mt-1">(Students can reapply for this scholarship in the next cycle if eligible)</small>
            </label>
        </div>
    </div>
    <div class="mb-2 w-full px-2">
        <div class="form-check">
            <input data-type="display-input" class="form-check-input" type="checkbox" id="v-exclusive" disabled>
            <label class="form-check-label">
                Exclusive Application
                <small class="text-neutral-500 block mt-1">(Students cannot apply to any other scholarship once they apply to this one)</small>
            </label>
        </div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Deadline</label>
        <div data-type="display-input" id="v-deadline" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Amount</label>
        <div data-type="display-input" id="v-amount" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-full px-2">
        <label>Sponsor</label>
        <div data-type="display-input" id="v-sponsor" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
</div>
<div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
    <button onclick="closeDrawer('viewScholarship')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Close</button>
</div>
</div>
</div>