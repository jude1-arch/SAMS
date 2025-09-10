<?php

/**
 * Loader ng repository function mula sa repositories dir
 */
function repository(string $file)
{
    $filePath = getenv("BASE_PATH") . '/repositories/' . $file . '.repo.php';
    if (file_exists($filePath)) {
        return require_once $filePath;
    }
    throw new Exception("Repository file [$file] not found at $filePath");
}
