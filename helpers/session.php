<?php

/**
 * Session helper para sa pag get o set ng value sa $_SESSION
 */
function session($key = null, $value = null)
{
    // Setter ng multiple values sa $_SESSION
    if (is_array($key)) {
        foreach ($key as $k => $v) {
            $_SESSION[$k] = $v;
        }
        return true;
    }

    // Setter ng isang value lang sa $_SESSION
    if (is_string($key) && $value !== null) {
        $_SESSION[$key] = $value;
        return true;
    }
    // Getter ng single o nested na value mula sa $_SESSION
    if (is_string($key)) {
        $keys = explode(',', $key);
        $sess = $_SESSION;
        foreach ($keys as $k) {
            if (!isset($sess[$k])) {
                return null;
            }
            $sess = $sess[$k];
        }
        return $sess;
    }
    // Getter ng buong $_SESSION
    if ($key === null) {
        return $_SESSION;
    }

    return null;
}
