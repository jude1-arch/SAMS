<?php
if (!defined("APP_NAME")) {
    define("APP_NAME", getenv("APP_NAME"));
}
if (!defined("BASE_PATH")) {
    define("BASE_PATH", getenv("BASE_PATH"));
}
if (!defined("BASE_URL")) {
    define("BASE_URL", getenv("BASE_URL"));
}
if (!defined("DB_HOST")) {
    define("DB_HOST", getenv("DB_HOST"));
}
if (!defined("DB_USER")) {
    define("DB_USER", getenv("DB_USER"));
}
if (!defined("DB_PASSWORD")) {
    define("DB_PASSWORD", getenv("DB_PASSWORD"));
}
if (!defined("DB_NAME")) {
    define("DB_NAME", getenv("DB_NAME"));
}
if (!defined("MAX_FAILED_LOGIN_ATTEMPT")) {
    define("MAX_FAILED_LOGIN_ATTEMPT", getenv("MAX_FAILED_LOGIN_ATTEMPT"));
}
if (!defined("FAILED_LOGIN_ATTEMPT_EXPIRES")) {
    define("FAILED_LOGIN_ATTEMPT_EXPIRES", getenv("FAILED_LOGIN_ATTEMPT_EXPIRES"));
}
