<?php
http_response_code(500);
$title = "500 - Internal server error";
require_once getenv("BASE_PATH") . '/error-pages/head.php';
?>
<div class="error">500</div>
<div class="message">
    Sorry, something went wrong on our server.<br />
    <small>Please try again later.</small>
</div>
<a href="<?= $backLink ?>">Go Back</a>