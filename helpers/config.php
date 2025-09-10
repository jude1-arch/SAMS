<?php

/**
 * Loader ng config file sa config dir
 */
function config(string $file)
{
    $filePath = getenv("BASE_PATH") . '/config/' . $file . '.php';
    if (file_exists($filePath)) {
        return require_once $filePath;
    }
    throw new Exception("Config file [$file] not found at $filePath");
}
