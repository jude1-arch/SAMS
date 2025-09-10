<div class="h-auto">
    <div id="tbl-departments"></div>
</div>

<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/departments/components/add-form', ["csrfToken" => $csrfToken]);
    partials('pages/admin/departments/components/edit-form', ["csrfToken" => $csrfToken]);
}
?>