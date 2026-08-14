<?php
require_once 'conection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? null;
    $categoria_id = $_POST['categoria_id'] ?? null;
    $nome = $_POST['nome'] ?? '';
    $sku = $_POST['codigo'] ?? $_POST['sku'] ?? '';
    $preco = $_POST['preco'] ?? 0;
    $estoque = $_POST['estoque'] ?? 0;

    // 1. CAPTURA E CONVERSÃO DO BOOLEANO
    // Se o valor enviado no radio for 'true' ou '1', gravamos 'true', senão 'false'
    $ativo_post = $_POST['ativo'] ?? 'false';
    $ativo = ($ativo_post === 'true' || $ativo_post === '1' || $ativo_post === 't') ? 'true' : 'false';

    if (!$id) {
        die("ID não informado.");
    }

    // 2. QUERY PARAMETRIZADA
    // O PostgreSQL entende 'true' e 'false' em $6 quando passado como parâmetro
    $sql = "UPDATE produtos 
            SET categoria_id = $1, 
                nome = $2, 
                sku = $3, 
                preco = $4, 
                estoque = $5, 
                ativo = $6
            WHERE id = $7";

    $params = array($categoria_id, $nome, $sku, $preco, $estoque, $ativo, $id);

    $result = pg_query_params($conection, $sql, $params);

    if (!$result) {
        die("Erro ao alterar o produto: " . pg_last_error($conection));
    } else {
        header("Location:http://localhost:8080/sistema_ecomerce_php_postgres/produtos/listar_produtos.php");
        exit;
    }
}

?>