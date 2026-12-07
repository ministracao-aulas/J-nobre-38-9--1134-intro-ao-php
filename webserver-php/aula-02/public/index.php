<?php

// ./public/index.php

/*
Como testar esse arquivo:

php -S 0.0.0.0:8000 webserver-php/aula-02/public/index.php
ou
php -S localhost:8000 -t ./webserver-php/aula-02/public ./webserver-php/aula-02/public/index.php

Depois, no navegador, acesse:
http://127.0.0.1:8000
ou:
http://127.0.0.1:8000/sobre
ou mais completo:
http://127.0.0.1:8000/paginas/contato?assunto=financeiro&plano=max
*/

$path = urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? ''
);
if (php_sapi_name() === 'cli-server') {
    $file = __DIR__ . $path;

    if (is_file($file)) {
        return false; // Deixa o servidor embutido servir o arquivo estático
    }
}

// Restante da lógica de rotas da aplicação...

$uri = urldecode($_SERVER['REQUEST_URI'] ?? '');

$fullUrl = implode('', [
    'http://',
    $_SERVER['SERVER_NAME'],
    ($_SERVER['SERVER_PORT'] ?? '80') == 80 ? '' : ":{$_SERVER['SERVER_PORT']}",
    $_SERVER['REQUEST_URI'] ?? '',
]);

echo '<pre>';
echo 'Acessou index.php' . PHP_EOL;
echo "Path: {$path}" . PHP_EOL;
echo "Full URL: {$fullUrl}" . PHP_EOL;
echo "URI: {$uri}" . PHP_EOL;
echo __FILE__ . ':' . __LINE__;

echo PHP_EOL;
echo 'Server vars: ';
var_export($_SERVER);
echo PHP_EOL;
echo '</pre>';
