<?php

require_once '../conection.php';

$sql = "
    SELECT
        clientes.id,
        clientes.nome,
        clientes.email,
        clientes.telefone,
        clientes.ativo,
        clientes.criado_em,

        enderecos.logradouro,
        enderecos.numero,
        enderecos.complemento,
        enderecos.bairro,
        enderecos.cidade,
        enderecos.estado,
        enderecos.cep

    FROM clientes

    LEFT JOIN enderecos
        ON enderecos.cliente_id = clientes.id
    ORDER BY clientes.nome;
";

$result = pg_query($conection, $sql);

if (!$result) {
    die("Erro ao buscar clientes: " . pg_last_error($conection));
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Lista de Clientes</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-12">

                <div class="card shadow-sm">

                    <div class="card-body p-4">

                        <!-- Cabeçalho -->

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div>

                                <h1 class="h4 mb-1">
                                    Clientes
                                </h1>

                                <p class="text-muted mb-0">
                                    Lista de clientes cadastrados
                                </p>

                            </div>

                            <a
                                href="form_cadastro_clientes.html"
                                class="btn btn-primary"
                            >
                                Novo Cliente
                            </a>

                        </div>


                        <!-- Tabela -->

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">

                                    <tr>

                                        <th>ID</th>

                                        <th>Nome</th>

                                        <th>E-mail</th>

                                        <th>Telefone</th>

                                        <th>Endereço</th>

                                        <th>Status</th>

                                        <th>Criado em</th>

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


                                            <!-- E-mail -->

                                            <td>

                                                <?= htmlspecialchars($row['email']) ?>

                                            </td>


                                            <!-- Telefone -->

                                            <td>

                                                <?= htmlspecialchars($row['telefone']) ?>

                                            </td>


                                            <!-- Endereço -->

                                            <td>

                                                <?php if ($row['logradouro']): ?>

                                                    <div>

                                                        <?= htmlspecialchars($row['logradouro']) ?>,
                                                        <?= htmlspecialchars($row['numero']) ?>

                                                        <?php if (!empty($row['complemento'])): ?>

                                                            -
                                                            <?= htmlspecialchars($row['complemento']) ?>

                                                        <?php endif; ?>

                                                    </div>

                                                    <small class="text-muted">

                                                        <?= htmlspecialchars($row['bairro']) ?>
                                                        -
                                                        <?= htmlspecialchars($row['cidade']) ?>/<?= htmlspecialchars($row['estado']) ?>

                                                        <br>

                                                        CEP:
                                                        <?= htmlspecialchars($row['cep']) ?>

                                                    </small>

                                                <?php else: ?>

                                                    <span class="text-muted">
                                                        Sem endereço
                                                    </span>

                                                <?php endif; ?>

                                            </td>


                                            <!-- Status -->

                                            <td>
                                                <?php if ($row['ativo'] === 't'): ?>
                                                    <span class="badge bg-success">Ativo</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inativo</span>
                                                <?php endif; ?>
                                            </td>


                                            <!-- Data -->

                                            <td>

                                                <?= date(
                                                    'd/m/Y H:i',
                                                    strtotime($row['criado_em'])
                                                ) ?>

                                            </td>


                                            <!-- Ações -->

                                            <td>

                                                <div class="d-flex gap-2">

                                                    <a
                                                        href="form_update_cliente.php?id=<?= $row['id'] ?>"
                                                        class="btn btn-warning btn-sm"
                                                    >
                                                        Atualizar
                                                    </a>


                                                    <a
                                                        href="excluir_cliente.php?id=<?= $row['id'] ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Tem certeza que deseja excluir este cliente?');"
                                                    >
                                                        Deletar
                                                    </a>

                                                </div>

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