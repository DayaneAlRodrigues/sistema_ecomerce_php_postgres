<?php
require_once 'conection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $apelido = $_POST['apelido'];
    $logradouro = $_POST['logradouro'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $cep = $_POST['cep'];

    // sql insert em clientes e endereços
    $sqlCliente = "INSERT INTO public.clientes
(nome, email, telefone, ativo, criado_em)
VALUES( $1, $2, $3, true, now())
RETURNING id;";

$paramsCliente = array($nome,$email,$telefone);

$result_insert_cliente = pg_query_params($conection, $sqlCliente, $paramsCliente);    
if (!$result_insert_cliente) {
    die("Erro ao cadastrar o cliente: " . pg_last_error($conection));
}else {
    // Pega o ID gerado pelo PostgreSQL
    $cliente = pg_fetch_assoc($result_insert_cliente);
    $cliente_id = $cliente['id'];
}

// sql insert endereco
$sqlEndereco = "INSERT INTO public.enderecos
(cliente_id, apelido, logradouro, numero, complemento, bairro, cidade, estado, cep, principal)
VALUES($1, $2, $3, $4, $5, $6, $7, $8,$9, true);";
$paramsEndereco = array($cliente_id, $apelido, $logradouro,$numero,$complemento,$bairro,$cidade,$estado,$cep);

$result_insert_endereco = pg_query_params($conection, $sqlEndereco, $paramsEndereco);
}
if (!$result_insert_endereco) {
    die("Erro ao cadastrar o endereço do cliente: " . pg_last_error($conection));
}else {
    header("Location:http://localhost:8080/sistema_ecomerce_php_postgres/clientes/listar_clientes.php");
        exit;
}
?>