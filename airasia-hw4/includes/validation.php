<?php
function validateCardName($name) {
    return is_string($name) && !empty(trim($name)) && strlen(trim($name)) <= 100;
}

function validateCardType($type) {
    return in_array($type, ['Travel', 'Dining', 'Retail'], true);
}

function validateCardValue($value) {
    return is_numeric($value) && (float)$value > 0;
}

function validatePoints($points) {
    return filter_var($points, FILTER_VALIDATE_INT) !== false && (int)$points > 0;
}

function validateId($id) {
    return filter_var($id, FILTER_VALIDATE_INT) !== false && (int)$id > 0;
}

function validateUsername($username) {
    $u = trim((string)$username);
    return preg_match('/^[a-zA-Z0-9_]{3,50}$/', $u) === 1;
}

function validatePersonName($name) {
    $n = trim((string)$name);
    return !empty($n) && strlen($n) <= 100;
}

function validatePassword($password) {
    return is_string($password) && strlen($password) >= 6 && strlen($password) <= 100;
}

function validateAccountType($type) {
    return in_array($type, ['Standard', 'Premium'], true);
}

function validateNonNegativeInt($val) {
    return filter_var($val, FILTER_VALIDATE_INT) !== false && (int)$val >= 0;
}
?>
