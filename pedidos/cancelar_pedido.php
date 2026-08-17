<?php

require_once '../conection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('ID do pedido inválido.');
}

$id = (int) $_GET['id'];

$sql = "
    UPDATE pedidos
    SET
        status = $1,
        atualizado_em = now()
    WHERE id = $2;";

$params = ['cancelado',$id];

$result = pg_query_params($conection,$sql,$params);

if (!$result) {
    die(
        "ERRO NO UPDATE: " . pg_last_error($conection));
}else {
    header("Location:http://localhost/sistema_ecomerce_php_postgres/pedidos/listar_pedidos.php");
    exit;
}


?>