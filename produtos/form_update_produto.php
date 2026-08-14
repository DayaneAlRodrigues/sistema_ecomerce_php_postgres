<?php
require_once '../conection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do produto inválido.");
}

$id = (int) $_GET['id'];

// Uso de consulta parametrizada com pg_query_params
$sql = "SELECT produtos.id AS id, 
               categorias.id AS categoria_id, 
               categorias.nome AS categoria, 
               produtos.nome, 
               produtos.sku, 
               produtos.preco, 
               produtos.estoque, 
               produtos.ativo 
        FROM produtos 
        INNER JOIN categorias ON categorias.id = produtos.categoria_id 
        WHERE produtos.id = $1";

$result = pg_query_params($conection, $sql, array($id));

if (!$result || pg_num_rows($result) === 0) {
    die("Produto não encontrado.");
}

// Extrai os dados antes do HTML (Sem necessidade de while)
$row = pg_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <h1 class="h4 mb-4">Alterar Produto</h1>

                        <form action="update_produto.php" method="POST">

                            <!-- IDs Ocultos (Agora $row['id'] possui valor!) -->
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="categoria_id" value="<?= $row['categoria_id'] ?>">

                            <!-- Categoria (Apenas leitura se não for permitir trocar) -->
                            <div class="mb-3">
                                <label for="categoria" class="form-label">Categoria</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="categoria"
                                    name="categoria"
                                    readonly
                                    value="<?= htmlspecialchars($row['categoria']) ?>"
                                >
                            </div>

                            <!-- Nome -->
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nome"
                                    name="nome"
                                    placeholder="Digite o nome do produto"
                                    required
                                    value="<?= htmlspecialchars($row['nome']) ?>"
                                >
                            </div>

                            <!-- Código / SKU -->
                            <div class="mb-3">
                                <label for="sku" class="form-label">Código (SKU)</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="sku"
                                    name="sku"
                                    placeholder="Digite o código do produto"
                                    required
                                    value="<?= htmlspecialchars($row['sku']) ?>"
                                >
                            </div>

                            <!-- Preço -->
                            <div class="mb-3">
                                <label for="preco" class="form-label">Preço</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="preco"
                                    name="preco"
                                    placeholder="0,00"
                                    step="0.01"
                                    min="0"
                                    required
                                    value="<?= htmlspecialchars($row['preco']) ?>"
                                >
                            </div>

                            <!-- Estoque -->
                            <div class="mb-3">
                                <label for="estoque" class="form-label">Estoque</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    id="estoque"
                                    name="estoque"
                                    placeholder="Quantidade em estoque"
                                    min="0"
                                    required
                                    value="<?= htmlspecialchars($row['estoque']) ?>"
                                >
                            </div>

                            <!-- Ativo -->
                            <div class="mb-4">
                                <label class="form-label d-block">Produto ativo?</label>

                                <div class="form-check form-check-inline">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="ativo"
                                        id="ativo_sim"
                                        value="t"
                                        <?= ($row['ativo'] === 't' || $row['ativo'] === true || $row['ativo'] == 1) ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label" for="ativo_sim">Sim</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="ativo"
                                        id="ativo_nao"
                                        value="f"
                                        <?= ($row['ativo'] === 'f' || $row['ativo'] === false || $row['ativo'] == 0) ? 'checked' : '' ?>
                                    >
                                    <label class="form-check-label" for="ativo_nao">Não</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Atualizar Produto
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>