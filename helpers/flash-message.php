<?php

/**
 * Set ng message sa $SESSION
 */
function set_flash_message($key, $message)
{
    $_SESSION['flash'][$key] = $message;
}
/**
 * Get ng message sa $SESSION then remove it pagkatapos, if existing, else return null
 */
function get_flash_message($key)
{
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}
