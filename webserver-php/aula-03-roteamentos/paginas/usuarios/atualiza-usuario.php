<?php

$usuarios = json_decode(file_get_contents(__DIR__ . '/usuarios.json'), true);

header('Content-Type: application/json');

$id = requestInput('id', type: 'integer');

if (!$id) {
    http_response_code(422);
    echo json_encode([
        'message' => 'ID must be a valid input number',
    ], 64 | 256 | 512);
    die;
}

$indexDoUsuario = array_find_key($usuarios, fn($usr) => $usr['id'] == $id);
$usuario = $usuarios[$indexDoUsuario] ?? null;

if (!$usuario) {
    responseJson([
        'message' => 'Not found User',
    ], 404, [
        'X-Name' => 'Nome',
    ]);
}

http_response_code($usuario ? 200 : 404);

$requestData = requestInput();

$usuario['updatedAt'] = date('c');
$usuario['name'] = $requestData['name'] ?? $usuario['name'] ?? null;
$usuario['email'] = $requestData['email'] ?? $usuario['email'] ?? null;
$usuario['active'] = $requestData['active'] ?? $usuario['active'] ?? true;
$usuario['password'] = $requestData['password'] ?? $usuario['password'] ?? null;

$usuarios[$indexDoUsuario] = $usuario;
file_put_contents(__DIR__ . '/usuarios.json', json_encode($usuarios, 64|128|256|512));

echo json_encode($usuario, 64 | 256 | 512);
