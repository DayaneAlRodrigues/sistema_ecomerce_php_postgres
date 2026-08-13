<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'conection.php';

$sql = "SELECT produtos.id, produtos.nome, produtos.sku,  categorias.nome as categoria,
produtos.preco, produtos.estoque, produtos.ativo, produtos.criado_em FROM produtos INNER JOIN categorias ON categorias.id= produtos.categoria_id 
ORDER BY produtos.nome";
$result = pg_query($conection, $sql);

if (!$result) {
    die("Erro ao buscar produtos: " . pg_last_error($conection));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de Produtos</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-sm">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <h1 class="h4 mb-1">Produtos</h1>
                                <p class="text-muted mb-0">
                                    Lista de produtos cadastrados
                                </p>
                            </div>

                            <a
                                href="form_produto.php"
                                class="btn btn-primary"
                            >
                                Novo Produto
                            </a>


                        </div>

                            <div class="table-responsive">

                                <table class="table table-hover align-middle">

                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nome</th>
                                            <th>Código</th>
                                            <th>Categoria</th>
                                            <th>Preço</th>
                                            <th>Estoque</th>
                                            <th>Status</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php while ($row = pg_fetch_assoc($result)): ?>

                                            <tr>

                                                <td>
                                                    <?= $row['id'] ?>
                                                </td>

                                                <td>
                                                    <strong>
                                                        <?= htmlspecialchars($row['nome']) ?>
                                                    </strong>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($row['sku']) ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($row['categoria'] ?? 'Sem categoria') ?>
                                                </td>

                                                <td>
                                                    R$
                                                    <?= number_format(
                                                        (float) $row['preco'],
                                                        2,
                                                        ',',
                                                        '.'
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <?= $row['estoque'] ?>
                                                </td>

                                                <td>

                                                    <?php if ($row['ativo'] == true): ?>

                                                        <span class="badge bg-success">
                                                            Ativo
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="badge bg-secondary">
                                                            Inativo
                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                                <td>
                                                        <span><a href="form_update_produto.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                            
                                                             Atualizar
                                                        </a>
                                                        </span>
                                                        <span><a href="excluir_produto.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                                         onclick="return confirm('Tem certeza que deseja apagar este produto?');">
                            
                                                             Deletar
                                                        </a>
                                                        </span>
                                                </td>

                                            </tr>

                                        <?php endwhile; ?>

                                    </tbody>

                                </table>

                            </div>

                    </div>

                </div>

            </div>
        </div>

    </div>

</body>
</html>