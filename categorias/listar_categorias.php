<?php
require_once '../conection.php';

$sql = "
    SELECT
        id,
        nome,
        descricao
    FROM categorias
    ORDER BY nome
";

$result = pg_query($conection, $sql);

if (!$result) {
    die("Erro ao buscar categorias: " . pg_last_error($conection));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de Categorias</title>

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

                        <!-- Cabeçalho -->

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <h1 class="h4 mb-1">
                                    Categorias
                                </h1>

                                <p class="text-muted mb-0">
                                    Lista de categorias cadastradas
                                </p>
                            </div>

                            <a
                                href="form_categoria.html"
                                class="btn btn-primary"
                            >
                                Nova Categoria
                            </a>

                        </div>


                        <!-- Tabela -->

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>
                                        <th>ID</th>
                                        <th>Nome</th>
                                        <th>Descrição</th>
                                        <th>Ações</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php while ($row = pg_fetch_assoc($result)): ?>

                                        <tr>

                                            <!-- ID -->

                                            <td>
                                                <?= $row['id'] ?>
                                            </td>


                                            <!-- Nome -->

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($row['nome']) ?>
                                                </strong>
                                            </td>


                                            <!-- Descrição -->

                                            <td>
                                                <?= htmlspecialchars(
                                                    $row['descricao'] ?? 'Sem descrição'
                                                ) ?>
                                            </td>


                                            <!-- Ações -->

                                            <td>

                                                <a
                                                    href="form_update_categoria.php?id=<?= $row['id'] ?>"
                                                    class="btn btn-warning btn-sm"
                                                >
                                                    Atualizar
                                                </a>

                                                <a
                                                    href="excluir_categoria.php?id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Tem certeza que deseja excluir esta categoria?');"
                                                >
                                                    Deletar
                                                </a>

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