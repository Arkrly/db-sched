<?php

declare(strict_types=1);

namespace Core;

final class Validator
{
    public static function string(string $field, mixed $value, int $min, int $max): ?string
    {
        if (!is_string($value)) {
            return "$field must be a string";
        }
        $length = strlen(trim($value));
        if ($length < $min || $length > $max) {
            return "$field must be between $min and $max characters";
        }
        return null;
    }

    public static function hostname(string $field, mixed $value): ?string
    {
        $error = self::string($field, $value, 3, 255);
        if ($error !== null) {
            return $error;
        }
        if (!preg_match('/^[a-zA-Z0-9-]+$/', $value)) {
            return "$field may only contain letters, numbers, and hyphens";
        }
        return null;
    }

    public static function ipAddress(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (!filter_var($value, FILTER_VALIDATE_IP)) {
            return "$field must be a valid IPv4 or IPv6 address";
        }
        return null;
    }

    public static function integer(string $field, mixed $value, int $min, int $max): ?string
    {
        if (!is_int($value)) {
            return "$field must be an integer";
        }
        if ($value < $min || $value > $max) {
            return "$field must be between $min and $max";
        }
        return null;
    }

    public static function enum(string $field, mixed $value, array $allowed): ?string
    {
        if (!is_string($value) || !in_array($value, $allowed, true)) {
            return "$field must be one of: " . implode(', ', $allowed);
        }
        return null;
    }

    public static function required(string $field, mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return "$field is required";
        }
        return null;
    }
}
