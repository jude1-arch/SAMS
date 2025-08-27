<?php
http_response_code(403);
$title = "403 - Access forbidden";
require_once getenv("BASE_PATH") . '/error-pages/head.php';
?>
<div class="error">403</div>
<div class="message">
    You don't have permission to view this resource.<br />
    <small>Please contact the administrator if you believe this is an error.</small>
</div>
<a href="<?= $backLink ?>">Go Back</a>