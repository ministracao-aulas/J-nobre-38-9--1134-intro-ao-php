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

$usuario = array_find($usuarios, fn($usr) => $usr['id'] === $id);

if (!$usuario) {
    http_response_code(404);
    echo json_encode([
        'message' => 'Not found User',
    ], 64 | 256 | 512);
    die;
}

http_response_code($usuario ? 200 : 404);

echo json_encode($usuario, 64 | 256 | 512);
