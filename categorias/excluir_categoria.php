<?php
require_once '../conection.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('Id do produto inválido');
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM categorias
        WHERE id=$id";     

$result = pg_query($conection,$sql);

if (!$result) {
    die("Erro ao deletar categoria" . pg_last_error($conection));
} else {
    header("Location:http://localhost/sistema_ecomerce_php_postgres/categorias/listar_categorias.php");
    exit;
}
?>