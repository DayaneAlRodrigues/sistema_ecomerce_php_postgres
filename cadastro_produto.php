<?php
    // categoria_id nome codigo preco estoque ativo

$host = 'localhost';   //'127.0.0.1'; // localhost
$port = '5432';
$dbname = 'postgres';
$user = 'postgres';
$password = 'postgres';

$connString = "host='{$host}' port='{$port}' dbname='{$dbname}' 
user='{$user}' password='{$password}'";

$conection = pg_connect($connString);
$sql = "INSERT INTO public.produtos
(id, categoria_id, nome, sku, preco, estoque, ativo, criado_em)
VALUES(nextval('produtos_id_seq'::regclass),'{$_POST['categoria_id']}', '{$_POST['nome']}', '{$_POST['codigo']}', '{$_POST['preco']}', '{$_POST['estoque']}' , {$_POST['ativo']}, now());";
    

    $result = pg_query($conection, $sql);

if (!$result) {
    echo "Ocorreu um erro.\n";
}
else{
    echo "<h2> Produto inserido com sucesso! </h2>";
    echo "<a href =listar_produtos.php>Ver Produtos </a>";
}
?>
