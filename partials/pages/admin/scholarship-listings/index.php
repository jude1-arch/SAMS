<div class="h-auto border rounded p-3 bg-white shadow-sm">
    <?php if (session('user,role') === 'campus_admin') { ?>
        <button class="!bg-green-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-green-500 hover:shadow-md duration-150" onclick="onClickAddScholarship()">
            <i class="fi fi-rr-add pt-1"></i>
            <span>Add Scholarship</span>
        </button>
    <?php } ?>
    <table id="tbl-scholarship-listings" class="table w-full"></table>
</div>
<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/scholarship-listings/components/add-form', ["csrfToken" => $csrfToken]);
    partials('pages/admin/scholarship-listings/components/edit-form', ["csrfToken" => $csrfToken]);
}
partials('pages/admin/scholarship-listings/components/view-detail');
?>