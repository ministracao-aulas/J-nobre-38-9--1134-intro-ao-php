<?php

$usuarios = json_decode(file_get_contents(__DIR__ . '/usuarios.json'), true);

header('Content-Type: application/json');

$name = requestInput('name', type: 'string');
$email = requestInput('email', type: 'email');
$active = requestInput('active', type: 'bool', default: true);
$password = requestInput('password', type: 'string');

$invalidKey = array_find_key([
    'name' => !$name,
    'email' => !$email,
    'active' => !$active,
    'password' => !($password && strlen($password) > 3),
], fn ($item) => $item);

if ($invalidKey) {
    http_response_code(422);
    echo json_encode([
        'error' => $error = sprintf('Invalid input: %s', $invalidKey),
        'message' => $error,
    ], 64 | 256 | 512);
    die;
}

$requestData = requestInput();

$usuario['createdAt'] = date('c');
$usuario['updatedAt'] = date('c');
$usuario['id'] = intval(date('dHms'));
$usuario['name'] = $requestData['name'] ?? null;
$usuario['email'] = $requestData['email'] ?? null;
$usuario['active'] = $requestData['active'] ?? true;
$usuario['password'] = $requestData['password'] ?? null;

$usuarios[] = $usuario;
file_put_contents(__DIR__ . '/usuarios.json', json_encode($usuarios, 64|128|256|512));
http_response_code(201);

echo json_encode($usuario, 64 | 256 | 512);
