<?php
    require_once 'conection.php';

    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        die("ID do produto inválido.");
    }

    $id = (int) $_GET['id'];
    
    $sql= "DELETE FROM produtos WHERE id=$id";
    $result = pg_query($conection, $sql);

    if(!$result){
        die("Erro ao deletar o produto: " . pg_last_error($conection));
    }else {
        header("Location:http://localhost:8080/php_conection_postgres/listar_produtos.php");
        exit;
    }

?>