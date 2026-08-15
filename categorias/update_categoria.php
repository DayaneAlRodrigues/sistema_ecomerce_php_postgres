<?php
require_once '../conection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];

    $sql = "UPDATE categorias
        SET nome=$1, 
        descricao=$2, 
        criado_em=now()
        WHERE id=$3";

    $params = array($nome, $descricao, $id);

    $result = pg_query_params($conection, $sql, $params);

    if (!$result) {
        die("Erro ao alterar categoria. " . pg_last_error($conection));
    } else {
        header("Location:http://localhost/sistema_ecomerce_php_postgres/categorias/listar_categorias.php");
        exit;
    }
}


?>