<?php

/**
 * Validator ng input from POST or GET request
 * 
 * @param mixed $value The value to validate.
 * @param string $type Field type ('string', 'number', 'date', 'int').
 * @param bool $required Is the field required?
 * @param array $options Optional parameters:
 *      - 'fieldName' : string, name para sa mga error messages
 *      - 'maxLen' : int, maximum length para sa string na field
 *      - 'hasMaxAmount' : bool
 *      - 'maxAmount' : int/float
 *      - 'hasMinAmount' : bool
 *      - 'minAmount' : int/float
 *      - 'hasAllowedValues' : bool
 *      - 'allowedValues' : array[] string/int
 */
function validateField($value, $type = 'string', $required = false, $fieldName = '', $options = [])
{
    $value = trim($value ?? '');
    $maxLen = $options['maxLen'] ?? 255;
    $hasMaxAmount = $options['hasMaxAmount'] ?? false;
    $maxAmount = $options['maxAmount'] ?? 999999;
    $hasMinAmount = $options['hasMinAmount'] ?? false;
    $minAmount = $options['minAmount'] ?? 0;
    $hasAllowedValues = $options['hasAllowedValues'] ?? false;
    $allowedValues = $options['allowedValues'] ?? [];

    if ($required && $value === '') {
        return "$fieldName is required";
    }

    switch ($type) {
        case 'number':
            if (!is_numeric($value)) return "$fieldName must be a valid number";
            if ($hasMinAmount && $value < $minAmount) {
                return "$fieldName must be at least $minAmount";
            } else if ($hasMaxAmount && $value > $maxAmount) {
                return "$fieldName must not exceed $maxAmount";
            } else {
                return null;
            }
        case 'int':
            if (filter_var($value, FILTER_VALIDATE_INT) === false) return "$fieldName must be a valid integer";
            if ($hasMinAmount && $value < $minAmount) {
                return "$fieldName must be at least $minAmount";
            } else if ($hasMaxAmount && $value > $maxAmount) {
                return "$fieldName must not exceed $maxAmount";
            } else {
                return null;
            }
        case 'date':
            $date = DateTime::createFromFormat('Y-m-d', $value);
            if (!$date || $date->format('Y-m-d') !== $value) return "$fieldName must be valid date (yyyy-mm-dd)";
            return null;

        case 'email':
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) return "$fieldName must be a valid email";
            return null;
        case 'string':
            if ($hasAllowedValues && !in_array($value, $allowedValues)) {
                return "$fieldName is invalid";
            } else if (strlen($value) > $maxLen) {
                return "$fieldName cannot exceed $maxLen characters";
            }
        default:
            return null;
    }
}
