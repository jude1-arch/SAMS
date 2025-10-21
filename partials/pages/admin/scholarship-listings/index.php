<div class="h-auto border rounded p-3 bg-white shadow-sm">
    <div class="flex border-b border-gray-200 mb-6">
        <button data-target="current-semester-tab" data-state="active" class="tab-btn px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent data-[state=active]:text-blue-600 data-[state=active]:border-b-2 data-[state=active]:border-blue-600 focus:outline-none">
            Current Semester
        </button>
        <button data-target="previous-semesters-tab" data-state="inactive" class="tab-btn px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent data-[state=active]:text-blue-600 data-[state=active]:border-b-2 data-[state=active]:border-blue-600 focus:outline-none">
            Previous Semesters
        </button>
    </div>
    <div id="current-semester-tab" class="tab-content">
        <?php if (session('user,role') === 'campus_admin') { ?>
            <button class="!bg-green-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-green-500 hover:shadow-md duration-150" onclick="onClickAddScholarship()">
                <i class="fi fi-rr-add pt-1"></i>
                <span>Add Scholarship</span>
            </button>
        <?php } ?>
        <table id="tbl-scholarship-listings" class="table w-full"></table>
    </div>
    <div id="previous-semesters-tab" class="tab-content hidden">
        <table id="tbl-previous-scholarship-listings" class="table w-full"></table>
    </div>
</div>
<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/scholarship-listings/components/add-form', ["csrfToken" => $csrfToken]);
    partials('pages/admin/scholarship-listings/components/edit-form', ["csrfToken" => $csrfToken]);
}
partials('pages/admin/scholarship-listings/components/view-detail');
?>