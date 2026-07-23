<?php
/**
 * Simple, reusable validation helpers.
 * Every form in the project runs its input through these before
 * touching the database.
 */

/**
 * Validates that a value is a whole number inside an (optional) range.
 * Returns [true, cleanValue] or [false, errorMessage].
 */
function validate_int($value, $min = null, $max = null) {
    $value = trim((string)$value);

    if ($value === '') {
        return [false, "This field is required."];
    }
    if (!ctype_digit($value) && !(strlen($value) && $value[0] === '-' && ctype_digit(substr($value, 1)))) {
        return [false, "This field must be a valid number."];
    }

    $intValue = (int)$value;

    if ($min !== null && $intValue < $min) {
        return [false, "Value must be at least $min."];
    }
    if ($max !== null && $intValue > $max) {
        return [false, "Value must be at most $max."];
    }
    return [true, $intValue];
}

/**
 * Validates a free-text string: not empty, letters/spaces only (plus a
 * few common characters), and a sane length limit so nobody can dump a
 * huge payload into a text input.
 */
function validate_string($value, $minLen = 1, $maxLen = 100) {
    $value = trim((string)$value);
    $len   = function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);

    if ($len < $minLen) {
        return [false, "This field is required."];
    }
    if ($len > $maxLen) {
        return [false, "This field is too long (max $maxLen characters)."];
    }
    // Letters (Arabic + English), numbers, spaces, dots, apostrophes and dashes only.
    if (!preg_match('/^[\p{L}\p{N}\s\.\'\-]+$/u', $value)) {
        return [false, "This field contains invalid characters."];
    }
    return [true, $value];
}

/**
 * Whitelist validator: makes sure a value is one of a fixed set of
 * allowed options (used for the city <select> in task 7).
 */
function validate_in_list($value, array $allowed) {
    $value = trim((string)$value);
    if (!in_array($value, $allowed, true)) {
        return [false, "Please choose a valid option from the list."];
    }
    return [true, $value];
}

/** Small helper to safely echo user-supplied text back into HTML. */
function h($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
