# sistema_ecomerce_php_postgres
Praticando conexão e crud com o banco de forma dinâmica

sistema_ecommerce/
│
├── index.php                         ← Página inicial / Dashboard
│
├── clientes/
│   ├── cadastro_cliente.php          ← Processa o cadastro
│   ├── form_cliente.php              ← Formulário de cadastro
│   ├── listar_clientes.php           ← Lista os clientes
│   ├── form_update_cliente.php       ← Formulário de atualização
│   ├── update_cliente.php            ← Processa a atualização
│   └── excluir_cliente.php           ← Exclui o cliente
│
├── produtos/
│   ├── cadastro_produto.php          ← Processa o cadastro
│   ├── form_produto.php              ← Formulário de cadastro
│   ├── listar_produtos.php           ← Lista os produtos
│   ├── form_update_produto.php       ← Formulário de atualização
│   ├── update_produto.php             ← Processa a atualização
│   └── excluir_produto.php            ← Exclui o produto
│
├── categorias/
│   ├── cadastro_categoria.php        ← Processa o cadastro
│   ├── form_categoria.php            ← Formulário de cadastro
│   ├── listar_categorias.php         ← Lista as categorias
│   ├── form_update_categoria.html    ← Formulário de atualização
│   ├── update_categoria.php          ← Processa a atualização
│   └── excluir_categoria.php         ← Exclui a categoria
│
├── pedidos/
│   ├── cadastro_pedido.php            ← Processa o cadastro
│   ├── form_pedido.php                ← Formulário de pedido
│   ├── listar_pedidos.php             ← Lista os pedidos
│   └── cancelar_pedido.php            ← Cancela o pedido
│
├── database/
│   └── schema.sql                     ← Estrutura do banco de dados
│
├── conection.php                      ← Conexão com PostgreSQL
├── .env                               ← Configurações locais (não versionada)
├── .env.example                       ← Exemplo das variáveis de ambiente
└── .gitignore                         ← Arquivos ignorados pelo Git