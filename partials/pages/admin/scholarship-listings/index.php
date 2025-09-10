<div class="h-auto">
    <div id="tbl-scholarship-listings"></div>
</div>
<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/scholarship-listings/components/add-form', ["csrfToken" => $csrfToken]);
    partials('pages/admin/scholarship-listings/components/edit-form', ["csrfToken" => $csrfToken]);
}
partials('pages/admin/scholarship-listings/components/view-detail');
?>