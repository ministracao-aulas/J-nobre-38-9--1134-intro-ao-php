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

        if (in_array($filterFlag, [FILTER_VALIDATE_INT, FILTER_VALIDATE_FLOAT], true)) {
            $value = is_scalar($value) ? $value - 0 : $value;
        }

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

if (!function_exists('requestJsonBody')) {
    /**
     * function requestJsonBody
     *
     * @param bool|null $associative
     * @return mixed
     */
    function requestJsonBody(bool|null $associative = true): mixed
    {
        $requestData = file_get_contents('php://input');
        $requestData = json_validate($requestData) ? json_decode($requestData, $associative) : [];

        return $requestData;
    }
}

if (!function_exists('requestInput')) {
    function requestInput(?string $key = null, mixed $default = null, null|int|string $type = null)
    {
        $request = array_merge(
            (array) requestJsonBody(true),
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

if (!function_exists('headerKeyMaker')) {
    /**
     * function headerKeyMaker
     *
     * @param string $key
     *
     * @return string
     */
    function headerKeyMaker(string $key): string
    {
        $key = strtolower($key);  // Deixo tudo em letras minúsculas
        $key = str_replace(['-', '_', '.'], ' ', $key);  // Separo as palavras em espaços

        $clearedWords = array_filter(
            explode(' ', $key), // Separo as palavras pelos espaços
            fn($w) => !empty($w) // ignore as strings vazias
        );

        return implode(
            '-', // Unifico tudo com '-' como separador
            array_map(
                'ucfirst', // Coloco todas as palavras com a primeira letra maiuscula
                $clearedWords
            )
        );
    }
}


if (!function_exists('responseHeaders')) {
    /**
     * function responseHeaders
     *
     * @param array $headers
     * @param bool $replace = true,
     * @param int $responseCode = 0
     *
     * @return void
     */
    function responseHeaders(
        array $headers = [],
        bool $replace = true,
        int $responseCode = 0,
    ): void {
        if (headers_sent()) {
            return;
        }

        $headers = array_filter($headers, 'is_scalar');

        foreach ($headers as $key => $value) {
            $key = trim(strval($key)) ? trim(strval($key)) : null;
            $value = trim(strval($value)) ? trim(strval($value)) : null;

            if (!$key || !$value) {
                continue;
            }

            $key = headerKeyMaker($key);

            header(
                "{$key}:{$value}",
                replace: $replace,
                response_code: $responseCode
            );
        }
    }
}

if (!function_exists('responseJson')) {
    /**
     * function responseJson
     *
     * @param mixed $data
     * @param int|null $status
     * @param array $headers
     *
     * @return void
     */
    function responseJson(
        mixed $data,
        int|null $status = 200,
        array $headers = [],
    ): void {
        if (!headers_sent()) {
            $status = filter_var($status, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE) ?? 200;
            $status = $status >= 100 && $status <= 550 ? $status : 200;
            http_response_code($status);
        }

        responseHeaders($headers);

        echo json_encode($data, 64 | 256 | 512);
        die;
    }
}


if (!function_exists('requestHeaders')) {
    /**
     * function requestHeaders
     *
     * @param ?string $key
     * @param mixed $default
     *
     * @return mixed
     */
    function requestHeaders(
        ?string $key = null,
        mixed $default = null,
    ): mixed {
        $headers = array_filter($_SERVER, fn($item) => str_starts_with($item, 'HTTP_'), ARRAY_FILTER_USE_KEY);

        foreach ($headers as $hKey => $value) {
            $newKey = preg_replace('/^Http-/', '', headerKeyMaker($hKey));
            unset($headers[$hKey]);
            $headers[$newKey] = $value;
        }

        if (!is_null($key)) {
            $key = headerKeyMaker($key);

            return array_key_exists($key, $headers) ? $headers[$key] : $default;
        }

        return $headers;
    }
}
