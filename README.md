# Seminário: Sistemas de Templates no PHP

Um CRUD simples de produtos em PHP + MySQL (PDO), usado na demonstração ao vivo do seminário.
A ideia é mostrar que header, menu e rodapé ficam em **um arquivo só** (`templates/`) e todas as páginas reaproveitam esses arquivos com `include`.

## Estrutura

```
meu-crud/
├── config/conexao.php     # único lugar com os dados do banco
├── templates/
│   ├── header.php         # <head> e abertura do <body>
│   ├── menu.php           # menu do sistema inteiro
│   └── footer.php         # rodapé e fechamento do HTML
├── listar.php             # READ
├── cadastrar.php          # CREATE
├── editar.php             # UPDATE
├── excluir.php            # DELETE (só lógica, sem tela)
├── clientes.php           # página usada na demo do link novo
├── assets/css/style.css
└── banco.sql              # cria o banco "loja" com produtos de exemplo
```

## Como rodar (XAMPP)

1. Abra o XAMPP e ligue **Apache** e **MySQL**.
2. Baixe este repositório (botão verde **Code > Download ZIP**) e extraia.
3. A pasta extraída vem como `seminario-templates-php-main`. Renomeie para `meu-crud` e copie para `C:\xampp\htdocs\`.
4. Abra http://localhost/phpmyadmin, vá na aba **SQL**, cole o conteúdo de `banco.sql` e clique em **Executar**.
5. Abra http://localhost/meu-crud. Deve aparecer a lista de produtos com o menu.

Se aparecer erro de senha do banco, ajuste `$senha` em `config/conexao.php`.

## Roteiro da demo (cerca de 3 minutos)

**Antes de começar**
- Abas abertas no navegador: `listar.php`, `cadastrar.php` e `editar.php?id=1`
- VS Code aberto com `config/conexao.php`, `templates/menu.php` e `listar.php`
- Fonte do editor em 22 ou mais (Ctrl + =)
- Deixe copiada a linha: `<a href="clientes.php">Clientes</a>`

**Slide 10 · Gabriel**
- Mostra `config/conexao.php`: dados do banco num lugar só.
- Mostra o `require_once` no topo de `listar.php`.

**Slide 11 · Akyza explica, Gabriel mostra**
- Abre `templates/menu.php`: só HTML, nenhuma lógica.
- Volta para `listar.php` e aponta o `include` do menu.

**Slide 12 · Gabriel**
- Em `templates/menu.php`, cola a linha do "Clientes" logo abaixo de "Novo produto" e salva (Ctrl + S).
- F5 em listar, cadastrar e editar: o link aparece nas três.
- Clica em "Clientes": a página abre com o menu, sem ninguém ter copiado nada.

**Depois da aula:** apague a linha do "Clientes" do `menu.php` para poder repetir a demo.

**Plano B:** se o XAMPP não funcionar no PC da sala, apresentem os slides 10 a 12, que mostram o mesmo código.
