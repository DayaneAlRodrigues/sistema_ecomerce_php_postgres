<?php
require_once '../conection.php';

$sql = "SELECT 
            pedidos.id,
            produtos.nome as produto,
            clientes.nome as cliente,

            enderecos.logradouro,
            enderecos.numero,
            enderecos.complemento,
            enderecos.bairro,
            enderecos.cidade,
            enderecos.estado,
            enderecos.cep,
           
            pedidos.status, 
            pedidos.total, 
            pedidos.criado_em

        FROM pedidos

        LEFT JOIN clientes
        ON clientes.id = pedidos.cliente_id

        LEFT JOIN enderecos
        ON enderecos.id = pedidos.endereco_id

        RIGHT JOIN itens_pedido AS itens
        ON itens.pedido_id = pedidos.id

        LEFT JOIN produtos
        ON produtos.id = itens.produto_id

        ORDER BY pedidos.criado_em;       
        
        ";


$result = pg_query($conection, $sql);

if (!$result) {
    die("Erro ao buscar produtos: " . pg_last_error($conection));
}

$pedidos = [];

while ($row = pg_fetch_assoc($result)) {

    $id = $row['id'];

    if (!isset($pedidos[$id])) {

        $pedidos[$id] = [
            'id' => $row['id'],
            'cliente' => $row['cliente'],
            'logradouro' => $row['logradouro'],
            'numero' => $row['numero'],
            'complemento' => $row['complemento'],
            'bairro' => $row['bairro'],
            'cidade' => $row['cidade'],
            'estado' => $row['estado'],
            'cep' => $row['cep'],
            'total' => $row['total'],
            'status' => $row['status'],
            'criado_em' => $row['criado_em'],
            'produtos' => []
        ];
    }

    $pedidos[$id]['produtos'][] = $row['produto'];
}


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de Produtos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-sm">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>
                                <h1 class="h4 mb-1">Pedidos</h1>
                                <p class="text-muted mb-0">
                                    Lista de pedidos
                                </p>
                            </div>


                        </div>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Produtos</th>
                                        <th>Cliente</th>
                                        <th>Endereço</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Data do Pedido</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($pedidos as $pedido): ?>

                                        <tr>

                                            <td>
                                                <?= $pedido['id'] ?>
                                            </td>

                                            <td>

                                                <?php foreach ($pedido['produtos'] as $produto): ?>

                                                    <div>
                                                        <?= htmlspecialchars($produto) ?>
                                                    </div>

                                                <?php endforeach; ?>

                                            </td>

                                            <td>
                                                <?= htmlspecialchars($pedido['cliente']) ?>
                                            </td>

                                            <td>

                                                <?= htmlspecialchars($pedido['logradouro']) ?>,
                                                <?= htmlspecialchars($pedido['numero']) ?>

                                                <?php if (!empty($pedido['complemento'])): ?>
                                                    -
                                                    <?= htmlspecialchars($pedido['complemento']) ?>
                                                <?php endif; ?>

                                                <br>

                                                <small class="text-muted">

                                                    <?= htmlspecialchars($pedido['bairro']) ?>
                                                    -
                                                    <?= htmlspecialchars($pedido['cidade']) ?>/<?= htmlspecialchars($pedido['estado']) ?>

                                                    <br>

                                                    CEP:
                                                    <?= htmlspecialchars($pedido['cep']) ?>

                                                </small>

                                            </td>

                                            <td>
                                                R$
                                                <?= number_format(
                                                    (float) $pedido['total'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($pedido['status']) ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($pedido['criado_em']) ?>
                                            </td>

                                            <!-- Ações -->

                                            <td>

                                                <div class="d-flex gap-2">

                                                    <a
                                                        href="cancelar_pedido.php?id=<?= $pedido['id'] ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Tem certeza que deseja cancelar o pedido?');"
                                                    >
                                                        Cancelar
                                                    </a>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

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