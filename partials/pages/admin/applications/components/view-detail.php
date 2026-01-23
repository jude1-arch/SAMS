<?php
partials('drawers/right-side-drawer', ['drawerId' => 'viewApplication', "width" => 'min-w-[350px] w-1/2 max-w-[600px]']);
?>
<div class="flex -mx-2 gap-y-4 flex-wrap h-full">
    <!-- <?php if (session('user,role') !== 'campus_admin'): ?>
        <div class="mb-2 w-1/2 px-2">
            <label>Campus</label>
            <div data-type="display-input" id="v-campus" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
        </div>
    <?php endif ?> -->
    <label class="w-full font-medium px-2 text-lg border-t pt-4">Scholarship Detail</label>
    <div class="mb-2 w-full px-2">
        <label>Scholarship Name</label>
        <div data-type="display-input" id="v-scholarship" class="bg-gray-200 h-max min-h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Deadline</label>
        <div data-type="display-input" id="v-deadline" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Amount</label>
        <div data-type="display-input" id="v-amount" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Funding</label>
        <div data-type="display-input" id="v-funding" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <label class="w-full font-medium px-2 text-lg border-t pt-4">Student Info</label>
    <div class="mb-2 w-1/2 px-2">
        <label>First Name</label>
        <div data-type="display-input" id="v-firstName" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Middle Name</label>
        <div data-type="display-input" id="v-middleName" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Last Name</label>
        <div data-type="display-input" id="v-lastName" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Age</label>
        <div data-type="display-input" id="v-age" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Year Level</label>
        <div data-type="display-input" id="v-yearLevel" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-full px-2">
        <label>Department</label>
        <div data-type="display-input" id="v-department" class="bg-gray-200 h-max min-h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-full px-2">
        <label>Program</label>
        <div data-type="display-input" id="v-program" class="bg-gray-200 h-max min-h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Contact Number</label>
        <div data-type="display-input" id="v-contactNumber" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Civil Status</label>
        <div data-type="display-input" id="v-civilStatus" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Sibling Order</label>
        <div data-type="display-input" id="v-siblingOrder" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/4 px-2">
        <label>Ethnicity</label>
        <div data-type="display-input" id="v-indigenousAffiliation" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Parent's Monthly Income</label>
        <div data-type="display-input" id="v-monthlyIncome" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <div class="mb-2 w-1/2 px-2">
        <label>Religion</label>
        <div data-type="display-input" id="v-religion" class="bg-gray-200 h-[34px] w-full rounded py-1 px-2 flex items-center"></div>
    </div>
    <label class="w-full font-medium px-2 text-lg border-t pt-4">Uploaded Requirements</label>
    <div class="mb-2 w-full px-2">
        <div data-type="display-input" id="viewRequirementsContainer" class="flex flex-wrap gap-y-2">
        </div>
    </div>
</div>
<div class="fixed border-t bottom-0 p-3 w-full left-0 flex items-center justify-end gap-4">
    <button onclick="closeDrawer('viewApplication')" class="flex items-center justify-center gap-2 bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-500 hover:shadow-md duration-150" type="button"><i class="fi fi-rr-cross-circle pt-1"></i> Close</button>
</div>
</div>
</div>