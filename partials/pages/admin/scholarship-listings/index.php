<div class="h-auto border rounded p-3 bg-white shadow-sm">
    <table id="tbl-scholarship-listings" class="table w-full"></table>
</div>
<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/scholarship-listings/components/add-form', ["csrfToken" => $csrfToken]);
    partials('pages/admin/scholarship-listings/components/edit-form', ["csrfToken" => $csrfToken]);
}
partials('pages/admin/scholarship-listings/components/view-detail');
?>