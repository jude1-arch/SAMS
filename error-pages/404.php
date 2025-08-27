<?php
http_response_code(404);
$title = "404 - Page not found";
require_once getenv("BASE_PATH") . '/error-pages/head.php';
?>
<div class="error">404</div>
<div class="message">
    The page you are looking for could not be found.<br />
    <small>It may have been removed, had its name changed, or is temporarily unavailable.</small>
</div>
<a href="<?= $backLink ?>">Go Back</a>