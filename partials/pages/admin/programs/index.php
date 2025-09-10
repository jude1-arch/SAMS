<div class="h-auto">
    <div id="tbl-programs"></div>
</div>
<?php
if (session('user,role') === 'campus_admin') {
    partials('pages/admin/programs/components/add-form', ["csrfToken" => $csrfToken, "departments" => $departments]);
    partials('pages/admin/programs/components/edit-form', ["csrfToken" => $csrfToken, "departments" => $departments]);
}
?>