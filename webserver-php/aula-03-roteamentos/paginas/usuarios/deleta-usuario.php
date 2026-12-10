<?php

$usuarios = json_decode(file_get_contents(__DIR__ . '/usuarios.json'), true);

header('Content-Type: application/json');

$id = requestInput('id', type: 'integer');

if (!$id) {
    responseJson([
        'message' => 'ID must be a valid input number',
    ], 422);
}

$indexDoUsuario = array_find_key($usuarios, fn($usr) => $usr['id'] == $id);
$userExists = !is_null($indexDoUsuario);

// $headerCustomizado = requestHeaders('Meu-Header-Na-Request');
// $bearerToken = requestHeaders('Authorization');

$userAgent = requestHeaders('user agent');

responseJson($userAgent);


if (!$userExists) {
    responseJson([
        'message' => 'Not found User',
    ], 404, [
        'X-Name' => 'Nome',
    ]);
}

unset($usuarios[$indexDoUsuario]);

file_put_contents(__DIR__ . '/usuarios.json', json_encode($usuarios, 64|128|256|512));

responseJson([
    'message' => 'User deleted successfully!',
], 200);
