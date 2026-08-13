<?php
require_once 'conection.php';
$sql = "INSERT INTO categorias
    (id, nome, descricao, criado_em)
    VALUES(nextval('categorias_id_seq'::regclass), 
    '{$_POST['nome']}', '{$_POST['descricao']}', now());";
    

    $result = pg_query($conection, $sql);

if (!$result) {
    echo "Ocorreu um erro.\n";
}
else{
    echo "Dados inseridos com sucesso!!!.\n";
}
?>
