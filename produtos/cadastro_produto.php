<?php

require_once '../conection.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $categoria_id = $_POST['categoria_id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $sku = $_POST['codigo'] ?? $_POST['sku'] ?? '';
    $preco = $_POST['preco'] ?? 0;
    $estoque = $_POST['estoque'] ?? 0;
    $ativo_post = $_POST['ativo'] ?? 'false';
    $ativo = ($ativo_post === 'true' || $ativo_post === '1' || $ativo_post === 't') ? 'true' : 'false';

$sql = "INSERT INTO public.produtos
(id, categoria_id, nome, sku, preco, estoque, ativo, criado_em)
VALUES(nextval('produtos_id_seq'::regclass),'{$categoria_id}', '{$nome}', 
'{$sku}', $preco, '{$estoque}' , {$ativo}, now());";


$result = pg_query($conection, $sql);

if (!$result) {
    echo "Ocorreu um erro.\n";
} else {
    header("Location:http://localhost/sistema_ecomerce_php_postgres/produtos/listar_produtos.php");
    exit;
}
}
?>