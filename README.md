# Agenda — Exercício 9: Separação em Camadas

Projeto PHP refatorado com arquitetura em três camadas, inspirada no padrão MVC.

---

## Estrutura de Pastas

```
projeto/
├── config/
│   ├── database.php       ← Classe Database (Singleton PDO)
│   └── flash.php          ← Sistema de Flash Messages
│
├── models/
│   ├── Contato.php        ← Entidade Contato
│   ├── ContatoDAO.php     ← Queries SQL de contatos
│   ├── Cliente.php        ← Entidade Cliente
│   ├── ClienteDAO.php     ← Queries SQL de clientes
│   ├── Produto.php        ← Entidade Produto
│   └── ProdutoDAO.php     ← Queries SQL de produtos
│
├── views/
│   ├── cabecalho.php      ← Template HTML reutilizável (nav + flash)
│   ├── contatos/
│   │   ├── lista.php      ← Listagem de contatos
│   │   └── form.php       ← Formulário (criar/editar)
│   ├── clientes/
│   │   ├── lista.php      ← Listagem de clientes
│   │   └── form.php       ← Formulário (criar/editar)
│   └── produtos/
│       ├── lista.php      ← Listagem de produtos
│       └── form.php       ← Formulário (criar/editar)
│
├── uploads/               ← Imagens de produtos enviadas
├── index.php              ← Roteador único da aplicação
└── README.md
```

---

## Separação de Responsabilidades

| Camada       | Onde                        | O que faz                                              |
|--------------|-----------------------------|--------------------------------------------------------|
| **Banco**    | `config/database.php`       | Cria e fornece a única conexão PDO (Singleton)         |
| **Model**    | `models/*.php`              | Entidades (dados) e DAOs (queries SQL com try/catch)   |
| **View**     | `views/**/*.php`            | Só HTML + variáveis PHP simples — zero lógica de banco |
| **Controle** | `index.php`                 | Roteia requisições, valida dados, chama DAO e View     |

---

## Como Executar

### Pré-requisitos
- PHP 8.0+
- MySQL 5.7+ ou MariaDB
- Servidor web (Apache/Nginx) **ou** PHP built-in server

### 1. Banco de dados

Execute o script de criação (arquivo `dbScript.txt` original):

```sql
CREATE DATABASE IF NOT EXISTS agenda
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE agenda;

CREATE TABLE contatos ( ... );
CREATE TABLE clientes ( ... );
CREATE TABLE produtos ( ... );
```

### 2. Configurar conexão

Edite `config/database.php` e ajuste as propriedades da classe `Database`:

```php
private string $host   = 'localhost';
private string $dbname = 'agenda';
private string $user   = 'root';
private string $pass   = '';
```

### 3. Iniciar o servidor

```bash
# Na raiz do projeto:
php -S localhost:8000
```

Acesse: [http://localhost:8000](http://localhost:8000)

---

## Roteamento

Toda a navegação passa por `index.php` via parâmetros GET:

| URL                                             | Ação                     |
|-------------------------------------------------|--------------------------|
| `index.php`                                     | Lista contatos           |
| `index.php?pagina=contatos&acao=novo`           | Formulário novo contato  |
| `index.php?pagina=contatos&acao=editar&id=1`    | Editar contato #1        |
| `index.php?pagina=contatos&acao=excluir&id=1`   | Excluir contato #1       |
| `index.php?pagina=clientes`                     | Lista clientes           |
| `index.php?pagina=clientes&acao=novo`           | Formulário novo cliente  |
| `index.php?pagina=produtos`                     | Lista produtos           |
| `index.php?pagina=produtos&acao=novo`           | Formulário novo produto  |

---

## Funcionalidades Implementadas

-  CRUD completo de **Contatos**
-  CRUD completo de **Clientes** (com validação de CPF e unicidade)
-  Listagem + Cadastro + Exclusão de **Produtos** (com upload de imagem)
-  **Flash Messages** — confirmações de sucesso/erro após redirecionamentos
-  **Singleton Database** — uma única conexão PDO por execução
-  **try/catch** em todas as operações de banco de dados nos DAOs
-  Views sem lógica de banco — apenas HTML + variáveis simples
-  Roteador único (`index.php`) sem arquivos espalhados por ação

---

## Padrões e Boas Práticas Aplicadas

- **Singleton** na camada de banco para evitar conexões duplicadas
- **DAO (Data Access Object)** — cada entidade tem sua classe de acesso exclusiva
- **Prepared Statements** em todas as queries — proteção contra SQL Injection
- **`htmlspecialchars()`** em todas as saídas — proteção contra XSS
- **`error_log()`** para registrar erros reais sem expô-los ao usuário
- **Flash Messages** via `$_SESSION` para feedback pós-redirect (padrão PRG)
- **Separação total**: views nunca acessam `$pdo` diretamente
