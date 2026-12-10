<?php

$usuarios = json_decode(file_get_contents(__DIR__ . '/usuarios.json'), true);

http_response_code(200);
header('Content-Type: application/json');

$filterName = $_REQUEST['name'] ?? null;
$filterActive = $_REQUEST['active'] ?? null;
$filterActive = requestInput('active', type: 'bool', default: true);
$filterEmail = requestInput('email', type: 'string');

$usuarios = array_filter($usuarios, function($usuario) use ($filterActive, $filterName, $filterEmail) {
    $result = true;

    if ($result && !is_null($filterActive)) {
        $result = ($usuario['active'] ?? false) === validateValue($filterActive, FILTER_VALIDATE_BOOLEAN);
    }

    if ($result && $filterName && !is_null($filterName)) {
        $result = str_contains(strtolower($usuario['name'] ?? ''), validateValue(strtolower($filterName), FILTER_DEFAULT));
    }

    if ($result && $filterEmail) {
        $result = str_contains(strtolower($usuario['email'] ?? ''), strtolower($filterEmail));
    }

    return $result;
}, $mode = 0);

echo json_encode($usuarios, 64|256|512);
