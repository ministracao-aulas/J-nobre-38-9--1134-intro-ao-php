<?php

$baseUrl = rtrim(implode('', [
    'http://',
    $_SERVER['SERVER_NAME'],
    ($_SERVER['SERVER_PORT'] ?? '80') == 80 ? '' : ":{$_SERVER['SERVER_PORT']}",
]), '/');

$makeUrl = function (string $path = '') use ($baseUrl) {
    $path = ltrim($path, '/');

    return $path ? "{$baseUrl}/{$path}" : $baseUrl;
};

$links = [
    [
        'label' => 'Home',
        'href' => $makeUrl('/'),
        'target' => '_self',
    ],
    [
        'label' => 'Contato',
        'href' => $makeUrl('/paginas/contato'),
        'target' => '_self',
    ],
    [
        'label' => 'Sobre',
        'href' => $makeUrl('/sobre'),
        'target' => '_self',
    ],
    [
        'label' => 'Inexistente (404)',
        'href' => $makeUrl('/pagina-inexistente'),
        'target' => '_self',
    ],
    [
        'label' => 'GitHub',
        'href' => 'https://github.com/ministracao-aulas/J-nobre-38-9--1134-intro-ao-php',
        'target' => '_blank',
    ],
]
?>
<ul>
<?=  array_reduce($links, function($acumulado, $link) {
        $label = $link['label'] ?? '';
        $href = $link['href'] ?? '#!';
        $target = $link['target'] ?? '';
        $target = $target ? "target=\"{$target}\"" : '';
        return "{$acumulado} <li><a href=\"{$href}\" {$target}>{$label}</a></li>" . PHP_EOL;
    }, '') ?>
</ul>
