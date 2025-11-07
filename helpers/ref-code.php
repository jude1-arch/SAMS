<?php

function generateRefCode()
{
    return strtoupper(bin2hex(random_bytes(3)));
}
