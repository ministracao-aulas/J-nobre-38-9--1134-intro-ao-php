<?php

// Arquivo de roteamento procedural DEMONSTRATIVO
// NÃO USAR COMO REFERÊNCIA de como fazer

/*
Como testar esse arquivo:

php -S 0.0.0.0:8000 webserver-php/aula-03-roteamentos/public/index.php
ou
php -S localhost:8000 -t ./webserver-php/aula-03-roteamentos/public ./webserver-php/aula-03-roteamentos/public/index.php

Depois, no navegador, acesse:
http://127.0.0.1:8000
ou:
http://127.0.0.1:8000/sobre
ou mais completo:
http://127.0.0.1:8000/paginas/contato?assunto=financeiro&plano=max
*/

require __DIR__ . '/../functions/global.php';

$path = rtrim(urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? ''
), '/') ?: '/';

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

$metodoHttp = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

$pastaDePaginas = realpath(__DIR__ . '/../paginas');
$obterArquivoDaPagina = fn (string $arquivo) => "{$pastaDePaginas}/{$arquivo}";
$paginaErro404 = $obterArquivoDaPagina('erros/404.php');

// GET, POST, PATCH/PUT, OPTIONS, DELETE
$rotas = [
    'GET:' . '/' => $obterArquivoDaPagina('home-com-outro-nome.php'),
    'GET:' . '/home' => $obterArquivoDaPagina('home-com-outro-nome.php'),
    'GET:' . '/paginas/contato' => $obterArquivoDaPagina('contato.php'),
    'GET:' . '/sobre' => $obterArquivoDaPagina('pagina-sobre.php'),
    'GET:' . '/usuarios' => $obterArquivoDaPagina('usuarios/lista-usuarios.php'),
    'GET:' . '/usuarios/show' => $obterArquivoDaPagina('usuarios/mostra-usuario.php'),
    'POST:' . '/usuarios' => $obterArquivoDaPagina('usuarios/cadastra-usuario.php'),
    'DELETE:' . '/usuarios' => $obterArquivoDaPagina('usuarios/deleta-usuario.php'),
    'PUT:' . '/usuarios' => $obterArquivoDaPagina('usuarios/atualiza-usuario.php'),
    'PATCH:' . '/usuarios' => $obterArquivoDaPagina('usuarios/atualiza-usuario.php'),
];

$metodoEPath = "{$metodoHttp}:{$path}";
$arquivoDaPagina = $rotas[$metodoEPath] ?? $paginaErro404;

responseHeaders([
    'X-Response-Time' => strval(time()),
    'X-Response-Date' => strval(date('c')),
]);

require $arquivoDaPagina;
