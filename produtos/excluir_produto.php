<?php
    require_once '../conection.php';

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die("ID do produto inválido.");
    }

    $id = (int) $_GET['id'];
    
    $sql= "DELETE FROM produtos WHERE id=$id";
    $result = pg_query($conection, $sql);

    if(!$result){
        die("Erro ao deletar o produto: " . pg_last_error($conection));
    }else {
        header("Location:http://localhost/sistema_ecomerce_php_postgres/produtos/listar_produtos.php");
        exit;
    }

?>