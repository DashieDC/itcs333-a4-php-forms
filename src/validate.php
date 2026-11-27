<?php
declare(strict_types=1);


// checks that the value is not empty (spaces only counts as empty)
function validate_required(string $v): bool
{
    return trim($v) !== '';
}

// checks that the email looks valid
function validate_email(string $v): bool
{
    return filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
}

// checks that the length is between min and max (including min and max)
function validate_length(string $v, int $min, int $max): bool
{
    $len = mb_strlen($v); // mb_strlen so other languages count right
    return $len >= $min && $len <= $max;
}
