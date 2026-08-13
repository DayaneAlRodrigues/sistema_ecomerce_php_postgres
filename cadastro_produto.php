<?php

require_once 'conection.php';
$sql = "INSERT INTO public.produtos
(id, categoria_id, nome, sku, preco, estoque, ativo, criado_em)
VALUES(nextval('produtos_id_seq'::regclass),'{$_POST['categoria_id']}', '{$_POST['nome']}', '{$_POST['codigo']}', '{$_POST['preco']}', '{$_POST['estoque']}' , {$_POST['ativo']}, now());";


$result = pg_query($conection, $sql);

if (!$result) {
    echo "Ocorreu um erro.\n";
} else {
    header("Location:http://localhost/sistema_ecomerce_php_postgres/listar_produtos.php");
    exit;
}
?>