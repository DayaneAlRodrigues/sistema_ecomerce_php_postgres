# Sistema de E-commerce em PHP e PostgreSQL

Sistema de e-commerce desenvolvido para estudos e prática de desenvolvimento **backend com PHP e PostgreSQL**.

O projeto tem como objetivo praticar conceitos de desenvolvimento web, operações CRUD, relacionamento entre tabelas, consultas SQL, integração entre PHP e PostgreSQL e organização de um sistema web.

---

## 🚀 Sobre o projeto

O sistema permite realizar o gerenciamento de diferentes entidades de um e-commerce, como:

- Clientes
- Endereços
- Produtos
- Categorias
- Pedidos
- Itens dos pedidos

O projeto está sendo desenvolvido como parte do meu processo de aprendizado em desenvolvimento backend.

O foco principal está na construção da lógica do sistema, integração com o banco de dados e utilização de PHP para processamento das informações.

---

## 🛠️ Tecnologias utilizadas

- PHP
- PostgreSQL
- SQL
- HTML5
- CSS3
- Bootstrap 5
- Apache
- XAMPP
- Git
- GitHub

---

## 📚 Conceitos praticados

Durante o desenvolvimento deste projeto estou praticando:

- CRUD
- Conexão PHP + PostgreSQL
- `SELECT`
- `INSERT`
- `UPDATE`
- `DELETE`
- `JOIN`
- `INNER JOIN`
- `LEFT JOIN`
- `FOREIGN KEY`
- `PRIMARY KEY`
- Relacionamento entre tabelas
- `pg_query()`
- `pg_query_params()`
- `pg_fetch_assoc()`
- Queries parametrizadas
- Validação de dados
- Variáveis de ambiente
- Organização de projeto
- Git e GitHub
- Exclusão lógica
- Relacionamento entre pedidos e itens de pedidos
- Transações de banco de dados

---

# 📁 Estrutura do projeto

```text
sistema_ecommerce/
│
├── index.php
│   └── Página inicial / Dashboard
│
├── clientes/
│   ├── cadastro_cliente.php
│   │   └── Processa o cadastro
│   ├── form_cadastro_clientes.html
│   │   └── Formulário de cadastro
│   ├── listar_clientes.php
│   │   └── Lista os clientes
│   ├── form_update_cliente.php
│   │   └── Formulário de atualização
│   ├── update_cliente.php
│   │   └── Processa a atualização
│   └── excluir_cliente.php
│       └── Exclui o cliente
│
├── produtos/
│   ├── cadastro_produto.php
│   │   └── Processa o cadastro
│   ├── form_produto.php
│   │   └── Formulário de cadastro
│   ├── listar_produtos.php
│   │   └── Lista os produtos
│   ├── form_update_produto.php
│   │   └── Formulário de atualização
│   ├── update_produto.php
│   │   └── Processa a atualização
│   └── excluir_produto.php
│       └── Exclui o produto
│
├── categorias/
│   ├── cadastro_categoria.php
│   │   └── Processa o cadastro
│   ├── form_categoria.php
│   │   └── Formulário de cadastro
│   ├── listar_categorias.php
│   │   └── Lista as categorias
│   ├── form_update_categoria.html
│   │   └── Formulário de atualização
│   ├── update_categoria.php
│   │   └── Processa a atualização
│   └── excluir_categoria.php
│       └── Exclui a categoria
│
├── pedidos/
│   ├── cadastro_pedido.php
│   │   └── Processa o cadastro
│   ├── form_pedido.php
│   │   └── Formulário de pedido
│   ├── listar_pedidos.php
│   │   └── Lista os pedidos
│   └── cancelar_pedido.php
│       └── Cancela o pedido
│
├── database/
│   └── schema.sql
│       └── Estrutura do banco de dados
│
├── conection.php
│   └── Conexão com PostgreSQL
│
├── .env
│   └── Configurações locais (não versionado)
│
├── .env.example
│   └── Exemplo das variáveis de ambiente
│
└── .gitignore
    └── Arquivos ignorados pelo Git
```

---

# 🗄️ Banco de dados

O projeto utiliza **PostgreSQL** como banco de dados.

O arquivo:

```text
database/schema.sql
```

contém a estrutura necessária para criação das tabelas utilizadas pelo sistema.

Entre as principais tabelas estão:

- `clientes`
- `enderecos`
- `categorias`
- `produtos`
- `pedidos`
- `itens_pedido`

### Relacionamentos principais

```text
clientes
   │
   └── enderecos
          │
          └── pedidos
                 │
                 └── itens_pedido
                         │
                         └── produtos
                                │
                                └── categorias
```

A tabela `itens_pedido` funciona como tabela intermediária entre `pedidos` e `produtos`.

---

# ⚙️ Pré-requisitos

Antes de executar o projeto, é necessário ter instalado:

### PHP

Versão recomendada:

```text
PHP 8.x
```

### PostgreSQL

O projeto utiliza PostgreSQL como banco de dados.

### XAMPP

O XAMPP será utilizado principalmente para executar o servidor Apache e disponibilizar os arquivos PHP localmente.

### Git

Necessário caso queira clonar o projeto diretamente do GitHub.

---

# 💾 Configurando o banco de dados

## 1. Criar o banco

Abra o PostgreSQL através do **pgAdmin**, DBeaver ou outro cliente PostgreSQL.

Crie um banco de dados, por exemplo:

```text
sistema_ecommerce
```

---

## 2. Executar o schema

Depois de criar o banco, execute o arquivo:

```text
database/schema.sql
```

Esse arquivo contém os comandos SQL necessários para criar as tabelas do sistema.

No DBeaver, por exemplo:

1. Conecte-se ao PostgreSQL.
2. Abra o banco `sistema_ecommerce`.
3. Abra o arquivo `database/schema.sql`.
4. Execute o script.

---

# 🔐 Configuração das credenciais

As informações de conexão com o banco não devem ser enviadas para o GitHub.

Crie um arquivo:

```text
.env
```

com as configurações do seu ambiente local.

Exemplo:

```env
DB_HOST=localhost
DB_PORT=5432
DB_NAME=sistema_ecommerce
DB_USER=postgres
DB_PASSWORD=sua_senha
```

O arquivo `.env` está incluído no `.gitignore` e não deve ser versionado.

---

## `.env.example`

Para permitir que outras pessoas saibam quais variáveis precisam configurar, o projeto possui:

```text
.env.example
```

Exemplo:

```env
DB_HOST=localhost
DB_PORT=5432
DB_NAME=sistema_ecommerce
DB_USER=postgres
DB_PASSWORD=
```

O arquivo `.env.example` **não contém credenciais reais**.

---

# 🌐 Executando o projeto com XAMPP

Depois de instalar o XAMPP:

### 1. Inicie o Apache

Abra o painel do XAMPP e inicie:

```text
Apache
```

O PostgreSQL continuará sendo executado pelo próprio serviço do PostgreSQL.

---

### 2. Coloque o projeto no diretório do XAMPP

No Linux, utilizando XAMPP/LAMPP, o projeto pode ficar em:

```text
/opt/lampp/htdocs/
```

Por exemplo:

```text
/opt/lampp/htdocs/sistema_ecommerce/
```

No Windows, normalmente:

```text
C:\xampp\htdocs\sistema_ecommerce\
```

---

### 3. Acesse pelo navegador

Com o Apache funcionando, acesse:

```text
http://localhost/sistema_ecommerce/
```

---

# 🔌 Conexão com o PostgreSQL

A conexão com o banco é realizada pelo arquivo:

```text
conection.php
```

As credenciais devem ser obtidas das variáveis de ambiente/configuração local e nunca devem ser publicadas no repositório.

---

# 🧪 Funcionalidades

## Clientes

- Cadastro de clientes
- Cadastro de endereço
- Listagem de clientes
- Atualização de clientes
- Atualização de endereço
- Exclusão de clientes
- Controle de cliente ativo/inativo

## Produtos

- Cadastro de produtos
- Listagem de produtos
- Atualização de produtos
- Exclusão de produtos
- Controle de estoque
- Controle de produto ativo/inativo
- Associação com categorias

## Categorias

- Cadastro de categorias
- Listagem de categorias
- Atualização de categorias
- Exclusão de categorias

## Pedidos

- Cadastro de pedidos
- Associação do pedido ao cliente
- Associação de produtos através da tabela `itens_pedido`
- Listagem de pedidos
- Cancelamento de pedidos

---

# 🤖 Uso de Inteligência Artificial

Durante o desenvolvimento deste projeto, utilizei ferramentas de Inteligência Artificial como apoio ao aprendizado e desenvolvimento.

As interfaces **HTML/CSS e componentes visuais** foram desenvolvidos com auxílio de IA, permitindo que o foco principal do projeto estivesse no desenvolvimento do **backend, lógica de negócio, PHP, SQL e integração com PostgreSQL**.

A utilização de IA fez parte do processo de aprendizado e desenvolvimento, sendo utilizada como ferramenta de apoio para:

- Estruturação das páginas HTML
- Estilização com Bootstrap
- Sugestões de código
- Identificação e correção de erros
- Explicação de conceitos
- Melhoria da organização do código

O objetivo principal deste projeto é demonstrar minha evolução e aprendizado na área de **desenvolvimento backend**.

---

# 🔒 Segurança

Informações sensíveis não devem ser armazenadas diretamente no código-fonte.

Por isso, arquivos como:

```text
.env
```

não são versionados no Git.

O `.gitignore` contém:

```gitignore
.env
```

O projeto também utiliza `pg_query_params()` em operações que recebem dados externos, reduzindo o risco de SQL Injection.

---

# 📌 Próximos passos

Algumas funcionalidades que pretendo implementar/evoluir:

- [ ] Dashboard com indicadores
- [ ] Sistema de login e autenticação
- [ ] Controle de usuários
- [ ] Melhor tratamento de erros
- [ ] Validações mais completas
- [ ] Transações nas operações envolvendo múltiplas tabelas
- [ ] Melhorias no gerenciamento de pedidos
- [ ] Paginação das listagens
- [ ] Pesquisa e filtros
- [ ] Controle de permissões
- [ ] Melhorias de segurança
- [ ] API REST para integração com o sistema

---

# 🎯 Objetivo do projeto

Este projeto faz parte do meu processo de aprendizado em desenvolvimento web, com foco especial em **backend utilizando PHP e PostgreSQL**.

Através dele estou buscando desenvolver experiência prática com:

```text
PHP
 ↓
Backend
 ↓
SQL
 ↓
PostgreSQL
 ↓
Relacionamento entre tabelas
 ↓
Regras de negócio
 ↓
CRUD
 ↓
Git / GitHub
```

---

# 👩‍💻 Desenvolvedora

**Dayane Rodrigues**

Projeto desenvolvido para fins de estudo, aprendizado e construção de portfólio profissional.