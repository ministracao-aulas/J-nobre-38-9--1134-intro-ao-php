# Webserver (Servidor HTTP) nativo do PHP

Um **servidor web** (servidor HTTP ou *webserver*) é um software responsável por receber requisições HTTP de clientes (como navegadores e outras aplicações), processá-las e retornar as respostas correspondentes, disponibilizando páginas, arquivos, dados e outros recursos através da rede.

O PHP já possui um **webserver embutido** no próprio binário, sem precisar instalar ou configurar um servidor externo (como NGINX, Apache ou IIS).

> **Atenção:** O webserver embutido do PHP é indicado apenas para **desenvolvimento e testes locais**. Em **produção**, utilize um servidor web completo (como NGINX ou Apache), que oferece recursos essenciais de desempenho, segurança, concorrência e gerenciamento de conexões.

**Resumindo:**
- **Desenvolvimento:** servidor embutido do PHP (`php -S`)
- **Produção:** infraestrutura apropriada com servidor HTTP externo (NGINX, Apache, etc.)

---

## Como executar o webserver do PHP

A sintaxe básica é:

```sh
php -S <servidor>:<porta> [parâmetros]
```

> Para encerrar o servidor a qualquer momento, pressione `Ctrl + C` no terminal.

### 1. Executando na pasta atual

```sh
php -S localhost:8000
```

Inicia o servidor usando o diretório atual como raiz (*document root*). Ao acessar `http://localhost:8000`, o PHP procurará automaticamente por `index.php` ou `index.html`.

- Use `localhost` (ou `127.0.0.1`) para aceitar conexões apenas da sua máquina.
- Use `0.0.0.0` para aceitar conexões de qualquer interface de rede (útil para testar de outros dispositivos na mesma rede ou em containers).

### 2. Apontando para um arquivo específico (Router script)

```sh
php -S 0.0.0.0:8000 arquivo.php
```

Executa o webserver direcionando **todas as requisições** para o arquivo especificado (`arquivo.php`). Isso é muito útil quando você possui um sistema próprio de gerenciamento de rotas e requisições (*front controller*).

### 3. Apontando para um diretório específico (`-t`)

```sh
php -S 0.0.0.0:8000 -t ./public
```

A flag `-t` (*target* / *document root*) define qual diretório será a raiz pública do servidor. No exemplo acima, apenas os arquivos dentro de `./public` ficam acessíveis via HTTP, mantendo o restante do código-fonte protegido fora da pasta pública.

### 4. Combinando diretório raiz (`-t`) e arquivo de rotas

```sh
php -S localhost:8000 -t ./public ./public/index.php
```

Serve arquivos estáticos (CSS, JS, imagens) diretamente a partir de `./public` e redireciona as demais requisições para `./public/index.php`.
