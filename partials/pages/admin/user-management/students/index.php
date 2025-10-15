<div class="h-auto border rounded p-3 bg-white shadow-sm">
    <?php if (session('user,role') === 'superadmin') { ?>
        <button class="!bg-green-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-green-500 hover:shadow-md duration-150" onclick="onClickAddStudent()">
            <i class="fi fi-rr-user-add pt-1"></i>
            <span>Add New Student</span>
        </button>
        <button class="!bg-blue-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-blue-500 hover:shadow-md duration-150" onclick="onClickBulkImport()">
            <i class="fi fi-tr-desktop-arrow-down pt-1"></i>
            <span>Bulk Import (.csv)</span>
        </button>
    <?php } ?>
    <table id="tbl-students" class="table w-full border display"></table>
</div>
<?php
if (session('user,role') === 'superadmin') {
    partials('pages/admin/user-management/campus-admins/components/add-form', ["csrfToken" => $csrfToken, "campuses" => $campuses]);
}
if (session('user,role') === 'campus_admin' || session('user,role') === 'superadmin') {
    partials('pages/admin/user-management/campus-admins/components/edit-form', ["csrfToken" => $csrfToken, "campuses" => $campuses]);;
}
?>