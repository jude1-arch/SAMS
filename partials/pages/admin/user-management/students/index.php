<div class="h-auto border rounded p-3 bg-white shadow-sm">
    <?php if (session('user,role') === 'superadmin') { ?>
        <form action="<?= BASE_URL ?>/api/admin/students/download/import-template" method="post" target="_blank" class="inline-block mr-2">
            <button type="submit" class="!bg-amber-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-amber-500 hover:shadow-md duration-150">
                <i class="fi fi-tr-desktop-arrow-down pt-1"></i>
                <span>Download Import Template</span>
            </button>
        </form>
        <form action="<?= BASE_URL ?>/api/admin/students/download/reference-data" method="post" target="_blank" class="inline-block mr-2">
            <button type="submit" class="!bg-blue-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-blue-500 hover:shadow-md duration-150">
                <i class="fi fi-tr-desktop-arrow-down pt-1"></i>
                <span>Download Reference Data</span>
            </button>
        </form>
        <button class="!bg-green-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-green-500 hover:shadow-md duration-150" onclick="onClickBulkImport()">
            <i class="fi fi-tr-desktop-arrow-down pt-1"></i>
            <span>Bulk Import (.xlsx)</span>
        </button>
    <?php } ?>
    <table id="tbl-students" class="table w-full border display"></table>
</div>
<?php
if (session('user,role') === 'superadmin') {
    partials('pages/admin/user-management/students/components/add-form', ["csrfToken" => $csrfToken, "campuses" => $campuses, 'departments' => $departments,]);
}
if (session('user,role') === 'campus_admin' || session('user,role') === 'superadmin') {
    partials('pages/admin/user-management/students/components/edit-form', ["csrfToken" => $csrfToken, "campuses" => $campuses, 'departments' => $departments,]);
}
?>