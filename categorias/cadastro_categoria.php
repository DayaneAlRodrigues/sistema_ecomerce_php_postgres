<?php
require_once '../conection.php';
$sql = "INSERT INTO categorias
    (id, nome, descricao, criado_em)
    VALUES(nextval('categorias_id_seq'::regclass), 
    '{$_POST['nome']}', '{$_POST['descricao']}', now());";
    

    $result = pg_query($conection, $sql);

if (!$result) {
    echo "Ocorreu um erro.\n";
}
else{
    header("Location:http://localhost:8080/sistema_ecomerce_php_postgres/categorias/listar_categorias.php");
        exit;
}

?>
