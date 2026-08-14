<?php
require_once '../conection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $endereco_id = $_POST['endereco_id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $ativo = $_POST['ativo'];
    $apelido = $_POST['apelido'];
    $logradouro = $_POST['logradouro'];
    $numero = $_POST['numero'];
    $complemento = $_POST['complemento'];
    $bairro = $_POST['bairro'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $cep = $_POST['cep'];
    $principal = $_POST['principal'];

    $sql_cliente = " UPDATE clientes
                    SET nome=$1, 
                    email=$2, 
                    telefone=$3, 
                    ativo=$4, 
                    criado_em=now()
                    WHERE id=$5; ";

    $paramsCliente = array($nome, $email, $telefone, $ativo, $id);

    $result_cliente = pg_query_params($conection, $sql_cliente, $paramsCliente);

    $sql_endereco = "UPDATE enderecos
                    SET apelido=$1, 
                    logradouro=$2, 
                    numero=$3, 
                    complemento=$4, 
                    bairro=$5, 
                    cidade=$6, 
                    estado=$7, 
                    cep=$8, 
                    principal=$9
                    WHERE id=$10";
    $paramsEndereco = array($apelido, $logradouro, $numero, $complemento, $bairro, $cidade, $estado, $cep, $principal, $endereco_id);

    $result_endereco = pg_query_params($conection, $sql_endereco, $paramsEndereco);

    if (!$result_cliente || !$result_endereco) {
        die("Erro ao alterar cliente e endereço. " . pg_last_error($conection));
    } else {
        header("Location:http://localhost/sistema_ecomerce_php_postgres/clientes/listar_clientes.php");
        exit;
    }
}
?>