<?php

$usuarios = json_decode(file_get_contents(__DIR__ . '/usuarios.json'), true);

http_response_code(200);
header('Content-Type: application/json');

$filterName = $_REQUEST['name'] ?? null;
$filterActive = $_REQUEST['active'] ?? null;
$filterActive = requestInput('active', type: 'bool', default: true);
$filterEmail = requestInput('email', type: 'string');

$usuarios = array_filter($usuarios, function($usuario) use ($filterActive, $filterName, $filterEmail) {
    if (!is_null($filterActive)) {
        return ($usuario['active'] ?? false) === filter_var($filterActive, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }

    if ($filterName && !is_null($filterName)) {
        return str_contains(strtolower($usuario['name'] ?? ''), filter_var(strtolower($filterName), FILTER_DEFAULT, FILTER_NULL_ON_FAILURE));
    }

    if ($filterEmail) {
        return str_contains(strtolower($usuario['email'] ?? ''), strtolower($filterEmail));
    }

    return $usuario;
}, $mode = 0);

echo json_encode($usuarios, 64|256|512);
