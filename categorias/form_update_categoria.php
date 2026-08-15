<?php

require_once '../conection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do cliente inválido.");
}

$id = (int) $_GET['id'];

$sql = "
    SELECT
        id,
        nome,
        descricao
        
    FROM categorias

    WHERE id = $id

    ORDER BY nome;
";

$result = pg_query( $conection,$sql);

if (!$result) {
    die("Erro ao buscar categoria: " . pg_last_error($conection));
}

$row = pg_fetch_assoc($result);

if (!$row) {
    die("Categoria não encontrada.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alterar Categoria</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow-sm">

                    <div class="card-body p-4">

                        <h1 class="h4 mb-4">
                            Alterar Categoria
                        </h1>

                        <form action="update_categoria.php" method="POST">

                            <!-- ID-->

                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">

                            <h2 class="h6 mb-3">
                                Dados da Categoria
                            </h2>


                            <!-- Nome -->

                            <div class="mb-3">

                                <label for="nome" class="form-label">
                                    Nome
                                </label>

                                <input type="text" class="form-control" id="nome" name="nome"
                                    value="<?= htmlspecialchars($row['nome']) ?>" required>

                            </div>


                            <!-- Descricao -->

                            <div class="mb-3">

                                <label
                                    for="descricao"
                                    class="form-label"
                                >
                                    Descrição
                                </label>

                                <textarea
                                    class="form-control"
                                    id="descricao"
                                    name="descricao"
                                    rows="5"
                                    placeholder="<?=htmlspecialchars($row['descricao']) ?>"
                                ></textarea>

                            </div>

                            <!-- Botões -->

                            <button type="submit" class="btn btn-primary">
                                Atualizar Cliente
                            </button>

                            <a href="listar_categorias.php" class="btn btn-secondary">
                                Cancelar
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>