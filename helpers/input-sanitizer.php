<?php

/**
 * Input sanitizer para maiwasan ang SQL injection
 */
function sanitize($value, $type = 'string')
{
    switch ($type) {
        case 'int':
            return filter_var($value, FILTER_VALIDATE_INT);
        case 'float':
            return filter_var($value, FILTER_VALIDATE_FLOAT);
        case 'email':
            return filter_var(trim($value), FILTER_VALIDATE_EMAIL);
        case 'url':
            return filter_var(trim($value), FILTER_VALIDATE_URL);
        case 'string':
            return trim($value);
        case 'password':
            return $value; // don’t trim, keep exact
        default:
            return trim($value);
    }
}
