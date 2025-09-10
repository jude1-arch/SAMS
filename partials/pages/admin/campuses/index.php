<div class="h-auto">
    <div id="tbl-campuses"></div>
</div>

<?php
partials('pages/admin/campuses/components/add-form', ["csrfToken" => $csrfToken]);
partials('pages/admin/campuses/components/edit-form', ["csrfToken" => $csrfToken]);
?>