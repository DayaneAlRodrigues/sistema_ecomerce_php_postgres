<?php

require_once '../conection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID do cliente inválido.");
}

$id = (int) $_GET['id'];

$sql = "
    SELECT
        clientes.id,
        clientes.nome,
        clientes.email,
        clientes.telefone,
        clientes.ativo,
        clientes.criado_em,

        enderecos.id AS endereco_id,
        enderecos.apelido,
        enderecos.logradouro,
        enderecos.numero,
        enderecos.complemento,
        enderecos.bairro,
        enderecos.cidade,
        enderecos.estado,
        enderecos.cep,
        enderecos.principal

    FROM clientes

    LEFT JOIN enderecos
        ON enderecos.cliente_id = clientes.id

    WHERE clientes.id = $id

    ORDER BY clientes.nome;
";

$result = pg_query(
    $conection,
    $sql
);

if (!$result) {
    die("Erro ao buscar cliente: " . pg_last_error($conection));
}

$row = pg_fetch_assoc($result);

if (!$row) {
    die("Cliente não encontrado.");
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Alterar Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow-sm">

                    <div class="card-body p-4">

                        <h1 class="h4 mb-4">
                            Alterar Cliente
                        </h1>

                        <form action="update_cliente.php" method="POST">

                            <!-- IDs -->

                            <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">

                            <input type="hidden" name="endereco_id"
                                value="<?= htmlspecialchars($row['endereco_id'] ?? '') ?>">


                            <!-- ========================= -->
                            <!-- DADOS DO CLIENTE -->
                            <!-- ========================= -->

                            <h2 class="h6 mb-3">
                                Dados do Cliente
                            </h2>


                            <!-- Nome -->

                            <div class="mb-3">

                                <label for="nome" class="form-label">
                                    Nome
                                </label>

                                <input type="text" class="form-control" id="nome" name="nome"
                                    value="<?= htmlspecialchars($row['nome']) ?>" required>

                            </div>


                            <!-- E-mail -->

                            <div class="mb-3">

                                <label for="email" class="form-label">
                                    E-mail
                                </label>

                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="exemplo@email.com" value="<?= htmlspecialchars($row['email']) ?>"
                                    required>

                            </div>


                            <!-- Telefone -->

                            <div class="mb-3">

                                <label for="telefone" class="form-label">
                                    Telefone
                                </label>

                                <input type="tel" class="form-control" id="telefone" name="telefone"
                                    placeholder="(00) 00000-0000" value="<?= htmlspecialchars($row['telefone']) ?>"
                                    required>

                            </div>


                            <!-- Status -->

                            <!-- Status -->

                            <div class="mb-4">

                                <label class="form-label d-block">
                                    Status do cliente
                                </label>

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input" type="radio" name="ativo" id="ativo_sim" value="t"
                                        <?= ($row['ativo'] === 't') ? 'checked' : '' ?>>

                                    <label class="form-check-label" for="ativo_sim">
                                        Ativo
                                    </label>

                                </div>

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input" type="radio" name="ativo" id="ativo_nao" value="f"
                                        <?= ($row['ativo'] === 'f') ? 'checked' : '' ?>>

                                    <label class="form-check-label" for="ativo_nao">
                                        Inativo
                                    </label>

                                </div>

                            </div>


                            <hr class="my-4">


                            <!-- ========================= -->
                            <!-- ENDEREÇO -->
                            <!-- ========================= -->

                            <h2 class="h6 mb-3">
                                Endereço
                            </h2>


                            <!-- Apelido -->

                            <div class="mb-3">

                                <label for="apelido" class="form-label">
                                    Apelido do endereço
                                </label>

                                <input type="text" class="form-control" id="apelido" name="apelido"
                                    placeholder="Ex.: Casa, Trabalho"
                                    value="<?= htmlspecialchars($row['apelido'] ?? '') ?>">

                            </div>


                            <!-- Logradouro -->

                            <div class="mb-3">

                                <label for="logradouro" class="form-label">
                                    Logradouro
                                </label>

                                <input type="text" class="form-control" id="logradouro" name="logradouro"
                                    placeholder="Rua, Avenida..."
                                    value="<?= htmlspecialchars($row['logradouro'] ?? '') ?>">

                            </div>


                            <!-- Número -->

                            <div class="mb-3">

                                <label for="numero" class="form-label">
                                    Número
                                </label>

                                <input type="text" class="form-control" id="numero" name="numero"
                                    value="<?= htmlspecialchars($row['numero'] ?? '') ?>">

                            </div>


                            <!-- Complemento -->

                            <div class="mb-3">

                                <label for="complemento" class="form-label">
                                    Complemento
                                </label>

                                <input type="text" class="form-control" id="complemento" name="complemento"
                                    placeholder="Apartamento, bloco..."
                                    value="<?= htmlspecialchars($row['complemento'] ?? '') ?>">

                            </div>


                            <!-- Bairro -->

                            <div class="mb-3">

                                <label for="bairro" class="form-label">
                                    Bairro
                                </label>

                                <input type="text" class="form-control" id="bairro" name="bairro"
                                    value="<?= htmlspecialchars($row['bairro'] ?? '') ?>">

                            </div>


                            <!-- Cidade -->

                            <div class="mb-3">

                                <label for="cidade" class="form-label">
                                    Cidade
                                </label>

                                <input type="text" class="form-control" id="cidade" name="cidade"
                                    value="<?= htmlspecialchars($row['cidade'] ?? '') ?>">

                            </div>


                            <!-- Estado -->

                            <div class="mb-3">

                                <label for="estado" class="form-label">
                                    Estado
                                </label>

                                <select class="form-select" id="estado" name="estado">

                                    <option value="">
                                        Selecione o estado
                                    </option>

                                    <?php

                                    $estados = [
                                        'AC' => 'Acre',
                                        'AL' => 'Alagoas',
                                        'AP' => 'Amapá',
                                        'AM' => 'Amazonas',
                                        'BA' => 'Bahia',
                                        'CE' => 'Ceará',
                                        'DF' => 'Distrito Federal',
                                        'ES' => 'Espírito Santo',
                                        'GO' => 'Goiás',
                                        'MA' => 'Maranhão',
                                        'MT' => 'Mato Grosso',
                                        'MS' => 'Mato Grosso do Sul',
                                        'MG' => 'Minas Gerais',
                                        'PA' => 'Pará',
                                        'PB' => 'Paraíba',
                                        'PR' => 'Paraná',
                                        'PE' => 'Pernambuco',
                                        'PI' => 'Piauí',
                                        'RJ' => 'Rio de Janeiro',
                                        'RN' => 'Rio Grande do Norte',
                                        'RS' => 'Rio Grande do Sul',
                                        'RO' => 'Rondônia',
                                        'RR' => 'Roraima',
                                        'SC' => 'Santa Catarina',
                                        'SP' => 'São Paulo',
                                        'SE' => 'Sergipe',
                                        'TO' => 'Tocantins'
                                    ];

                                    foreach ($estados as $sigla => $nomeEstado):

                                        ?>

                                        <option value="<?= $sigla ?>" <?= ($row['estado'] === $sigla) ? 'selected' : '' ?>>
                                            <?= $nomeEstado ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>


                            <!-- CEP -->

                            <div class="mb-4">

                                <label for="cep" class="form-label">
                                    CEP
                                </label>

                                <input type="text" class="form-control" id="cep" name="cep" placeholder="00000-000"
                                    value="<?= htmlspecialchars($row['cep'] ?? '') ?>">

                            </div>

                            <!-- Principal -->
                            <!-- Principal -->

                            <div class="mb-4">

                                <label class="form-label d-block">
                                    Tipo do endereço
                                </label>

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input" type="radio" name="principal" id="principal_sim"
                                        value="t" <?= ($row['principal'] === 't') ? 'checked' : '' ?>>

                                    <label class="form-check-label" for="principal_sim">
                                        Principal
                                    </label>

                                </div>

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input" type="radio" name="principal" id="principal_nao"
                                        value="f" <?= ($row['principal'] === 'f') ? 'checked' : '' ?>>

                                    <label class="form-check-label" for="principal_nao">
                                        Outro
                                    </label>

                                </div>

                            </div>


                            <!-- Botões -->

                            <button type="submit" class="btn btn-primary">
                                Atualizar Cliente
                            </button>

                            <a href="listar_clientes.php" class="btn btn-secondary">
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