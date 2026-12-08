<?php

if (!function_exists('validateValue')) {
    function validateValue(mixed $value, null|int|string $type = null, mixed $default = null)
    {
        $filterFlag = match ($type) {
            FILTER_VALIDATE_BOOLEAN, 'bool', 'boolean' => FILTER_VALIDATE_BOOLEAN,
            FILTER_VALIDATE_INT, 'int', 'integer' => FILTER_VALIDATE_INT,
            FILTER_VALIDATE_FLOAT, 'double', 'float' => FILTER_VALIDATE_FLOAT,
            FILTER_VALIDATE_URL, 'url', 'uri' => FILTER_VALIDATE_URL,
            FILTER_VALIDATE_EMAIL, 'mail', 'email' => FILTER_VALIDATE_EMAIL,
            FILTER_DEFAULT, 'string', 'str', 'default', 'any', 'mixed' => FILTER_DEFAULT,
            default => FILTER_DEFAULT,
        };

        $value = filter_var($value, $filterFlag, FILTER_NULL_ON_FAILURE);

        if (!is_null($value)) {
            return $value;
        }

        if (is_null($default)) {
            return $default;
        }

        return validateValue(
            $default,
            type: $type,
            default: $default
        );
    }
}

if (!function_exists('requestInput')) {
    function requestInput(?string $key = null, mixed $default = null, null|int|string $type = null)
    {
        $request = array_merge(
            $_REQUEST ?? [],
            $_POST ?? [],
            $_GET ?? [],
        );

        if (is_null($key)) {
            return $request;
        }

        $value = array_key_exists($key, $request) ? $request[$key] : $default;

        if (is_null($type)) {
            return $value;
        }

        return validateValue($value, $type, $default);
    }
}
