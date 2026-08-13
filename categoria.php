<?php
$host = 'localhost';   //'127.0.0.1'; // localhost
$port = '5432';
$dbname = 'postgres';
$user = 'postgres';
$password = 'postgres';

$connString = "host='{$host}' port='{$port}' dbname='{$dbname}' 
user='{$user}' password='{$password}'";

$conection = pg_connect($connString);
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
