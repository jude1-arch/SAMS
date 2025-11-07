<div class="h-auto border rounded p-3 bg-white shadow-sm">
    <button class="!bg-green-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-green-500 hover:shadow-md duration-150" onclick="onClickAddCampusAdmin()">
        <i class="fi fi-rr-add pt-1"></i>
        <span>Add New Campus Admin</span>
    </button>
    <table id="tbl-campus-admins" class="table w-full border display"></table>
</div>
<?php
if (session('user,role') === 'head_admin' || session('user,role') === 'superadmin') {
    partials('pages/admin/user-management/campus-admins/components/add-form', ["csrfToken" => $csrfToken, "campuses" => $campuses]);
    partials('pages/admin/user-management/campus-admins/components/edit-form', ["csrfToken" => $csrfToken, "campuses" => $campuses]);;
}
?>