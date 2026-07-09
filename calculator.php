<?php

declare(strict_types=1);

function parse_input_number(string $value): ?float
{
    $trimmed = trim($value);

    if ($trimmed == '') {
        return null;
    }

    $parsed = filter_var($trimmed, FILTER_VALIDATE_FLOAT);

    if ($parsed === false) {
        return null;
    }

    return (float) $parsed;
}

function parse_input_integer(string $value): ?int
{
    $trimmed = trim($value);

    if ($trimmed == '') {
        return null;
    }

    $parsed = filter_var($trimmed, FILTER_VALIDATE_INT);

    if ($parsed === false) {
        return null;
    }

    return (int) $parsed;
}

function calculate_numbers(float $left, float $right, string $operation): float
{
    switch ($operation) {
        case '+':
            return $left + $right;

        case '-':
            return $left - $right;

        case '*':
            return $left * $right;

        case '/':
            if ($right == 0.0) {
                throw new InvalidArgumentException('Division by zero is not allowed.');
            }

            return $left / $right;

        default:
            throw new InvalidArgumentException('Unsupported operation selected.');
    }
}

function verify_age_value(int $age): string
{
    if ($age < 0) {
        throw new InvalidArgumentException('Age cannot be negative.');
    }

    if ($age < 18) {
        return 'Access denied: you must be at least 18 years old.';
    }

    return 'Age verified: access granted.';
}

function build_multiplication_table(int $number, int $limit = 12): array
{
    if ($limit < 1) {
        throw new InvalidArgumentException('Table limit must be at least 1.');
    }

    $rows = [];

    for ($index = 1; $index <= $limit; $index++) {
        $rows[] = [
            'expression' => $number . ' x ' . $index,
            'result' => (string) ($number * $index),
        ];
    }

    return $rows;
}

function get_weekday_options(): array
{
    return [
        'monday' => 'Monday',
        'tuesday' => 'Tuesday',
        'wednesday' => 'Wednesday',
        'thursday' => 'Thursday',
        'friday' => 'Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday',
    ];
}

function normalize_weekday(string $weekday): ?string
{
    $weekday = strtolower(trim($weekday));
    $options = get_weekday_options();

    return array_key_exists($weekday, $options) ? $weekday : null;
}
