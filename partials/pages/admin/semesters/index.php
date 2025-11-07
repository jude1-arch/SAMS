<div class="h-auto">
    <div id="tbl-semesters"></div>
</div>
<?php
if (session('user,role') === 'head_admin') {
    partials('pages/admin/semesters/components/add-form', ["csrfToken" => $csrfToken, "years" => $years]);
    partials('pages/admin/semesters/components/edit-form', ["csrfToken" => $csrfToken, "years" => $years]);
}
?>