<?php
require_once '../conection.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Id do produto inválido');
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM clientes
        WHERE id=$id";

$result = pg_query($conection, $sql);

if (!$result) {
    die('Erro ao excluir o cliente' . pg_last_error($conection));
} else {
    header("Location:http://localhost/sistema_ecomerce_php_postgres/clientes/listar_clientes.php");
    exit;
}
?>