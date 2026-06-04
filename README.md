 # Sistema de Agendamentos TechSolutions

Sistema web em PHP para controle interno de usuários e tarefas da empresa TechSolutions.

## Objetivo do sistema

Informa o processo de agendamento de serviços internos, permitindo autenticação de usuários, visualização de indicadores no dashboard e gerenciamento completo de usuários e tarefas.

## Tecnologias utilizadas

- PHP
- MySQL
- MySQLi
- HTML
- CSS
- XAMPP
- Stitch with Google como referência visual do layout(Front-end)

## Estrutura do projeto

Crud-gerencial/
+-- assets/
|   +-- css/
|       +-- style.css
|   +-- img/
|       +-- print-dashboard.png
|       +-- print-login.png
|       +-- print-usuarios.png
+-- layout/
|   +-- topo.php
|   +-- rodape.php
+-- tarefas/
|   +-- cadastrar.php
|   +-- editar.php
|   +-- excluir.php
|   +-- listar.php
+-- usuarios/
|   +-- cadastrar.php
|   +-- editar.php
|   +-- excluir.php
|   +-- listar.php
+-- banco.sql
+-- conexao.php
+-- dashboard.php
+-- funcoes.php
+-- index.php
+-- login.php
+-- logout.php
+-- validar.php

## Instalação

1.Acesse `http://localhost/Crud-gerencial/login.php`.

## Configuração do banco de dados

O sistema cria automaticamente o banco de dados e as tabelas ao abrir o projeto, usando as configurações de `conexao.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db = "empresa_agendamento";
```

Também existe o arquivo `banco.sql`, pra importar manualmente pro phpMyAdmin.

```sql
CREATE DATABASE empresa_agendamento;

USE empresa_agendamento;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
    senha VARCHAR(100)
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    descricao TEXT,
    data_tarefa DATE,
    status VARCHAR(50)
);
```

## Como acesso do sistema

Usuário inicial:

- Email: `admin@admin.com`
- Senha: `123456`

## Funcionalidades

- Tela de login com autenticação por email e senha
- Proteção de páginas com sessão
- Logout
- Dashboard com indicadores
- CRUD de usuários
- CRUD de tarefas
- Formulários com `$_POST`
- Edição e exclusão com `$_GET`
- Consultas com `mysqli_query()`
- Listagens com `while` e `mysqli_fetch_assoc()`
- Redirecionamentos com `header()`

## Prints do sistema funcionando

### Login

![Tela de login](assets/img/print-login.png)

### Dashboard

![Dashboard](assets/img/print-dashboard.png)

### Usuários

![Listagem de usuários](assets/img/print-usuarios.png)
