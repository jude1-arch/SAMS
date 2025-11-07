<?php

function convertTZ($datetime, $format = 'Y-m-d H:i:s T', $from = 'UTC', $to = 'Asia/Manila',)
{
    return (new DateTime($datetime, new DateTimeZone($from)))
        ->setTimezone(new DateTimeZone($to))
        ->format($format);
}
