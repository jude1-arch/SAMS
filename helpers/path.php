<?php

/**
 * Get current path mula sa URL - 
 * eg http://localhost/admin/dashboard/sample?query=sample
 * ang irereturn niya ay '/admin/dashboard/sample'
 */
function getCurrentPath($server)
{
    return str_replace(".php", "", strtok($server['REQUEST_URI'], '?'));
}
