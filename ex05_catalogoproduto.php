<?php

function cadastrarProdutos()
{
    $produtos = [];

    for ($i = 1; $i <= 5; $i++) {

        echo PHP_EOL;

        $nome = readline("Nome do produto $i: ");
        $preco = (float) readline("Preco: R$ ");

        $produto = [
            "nome" => $nome,
            "preco" => $preco
        ];

        $produtos[] = $produto;
    }

    return $produtos;
}

function listarProdutos($produtos)
{
    echo PHP_EOL;
    echo "===== PRODUTOS =====" . PHP_EOL;

    foreach ($produtos as $produto) {

        echo $produto["nome"]
            . " - R$ "
            . number_format($produto["preco"], 2, ',', '.')
            . PHP_EOL;
    }
}

function calcularTotal($produtos)
{
    $total = 0;

    foreach ($produtos as $produto) {
        $total = $total + $produto["preco"];
    }

    return $total;
}

function calcularMedia($produtos)
{
    $total = calcularTotal($produtos);
    $quantidade = 0;

    foreach ($produtos as $produto) {
        $quantidade++;
    }

    return $total / $quantidade;
}

function listarProdutosCaros($produtos)
{
    echo PHP_EOL;
    echo "Produtos com preco maior ou igual a R$ 100:" . PHP_EOL;

    foreach ($produtos as $produto) {

        if ($produto["preco"] >= 100) {

            echo $produto["nome"]
                . " - R$ "
                . number_format($produto["preco"], 2, ',', '.')
                . PHP_EOL;
        }
    }
}


// Programa principal

$produtos = cadastrarProdutos();

listarProdutos($produtos);

$total = calcularTotal($produtos);
$media = calcularMedia($produtos);

echo PHP_EOL;
echo "Quantidade de produtos: 5" . PHP_EOL;

echo "Soma dos precos: R$ "
    . number_format($total, 2, ',', '.')
    . PHP_EOL;

echo "Preco medio: R$ "
    . number_format($media, 2, ',', '.')
    . PHP_EOL;

listarProdutosCaros($produtos);

