<?php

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
