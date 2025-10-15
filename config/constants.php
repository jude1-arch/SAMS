<?php
if (!defined("APP_DEBUG")) {
    define("APP_DEBUG", getenv("APP_DEBUG"));
}
if (!defined("APP_NAME")) {
    define("APP_NAME", getenv("APP_NAME"));
}
if (!defined("PUBLIC_NAME")) {
    define("PUBLIC_NAME", getenv("PUBLIC_NAME"));
}
if (!defined("PROJECT_ROOT")) {
    define("PROJECT_ROOT", getenv("PROJECT_ROOT"));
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
if (!defined("DB_PORT")) {
    define("DB_PORT", getenv("DB_PORT"));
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
if (!defined("DB_PORT")) {
    define("DB_PORT", getenv("DB_PORT"));
}
if (!defined("MAX_FAILED_LOGIN_ATTEMPT")) {
    define("MAX_FAILED_LOGIN_ATTEMPT", getenv("MAX_FAILED_LOGIN_ATTEMPT"));
}
if (!defined("FAILED_LOGIN_ATTEMPT_EXPIRES")) {
    define("FAILED_LOGIN_ATTEMPT_EXPIRES", getenv("FAILED_LOGIN_ATTEMPT_EXPIRES"));
}
if (!defined("MAX_ALLOWED_FILE_SIZE")) {
    define("MAX_ALLOWED_FILE_SIZE", getenv("MAX_ALLOWED_FILE_SIZE"));
}
if (!defined("ALLOWED_FILE_TYPES")) {
    define("ALLOWED_FILE_TYPES", getenv("ALLOWED_FILE_TYPES"));
}
if (!defined("DEFAULT_CAMPUS_ADMIN_PASSWORD")) {
    define("DEFAULT_CAMPUS_ADMIN_PASSWORD", getenv("DEFAULT_CAMPUS_ADMIN_PASSWORD"));
}