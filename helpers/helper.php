<?php

/**
 * Loader ng helper function sa helpers dir
 */
function helper(string $file)
{
    $filePath = getenv("BASE_PATH") . '/helpers/' . $file . '.php';
    if (file_exists($filePath)) {
        return require_once $filePath;
    }
    throw new Exception("Helper file [$file] not found at $filePath");
}
