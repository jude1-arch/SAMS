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

/**
 * Loader ng partial template o file sa partials folder, tulad ng layouts, header, sidebar, navbar, etc.
 * @param string $file
 * Yung mismong filename ng partial excluded ang '.php' extension
 * @param array $data [optional] Yung array of objects na gusto mong ipasa sa partial tulad ng data from a certain table
 */
function partials(string $file, array $data = [])
{
    $filePath = getenv("BASE_PATH") . '/partials/' . $file . '.php';
    if (file_exists($filePath)) {
        extract($data);
        return require $filePath;
    }
    throw new Exception("Partial [$file] not found at $filePath");
}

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
