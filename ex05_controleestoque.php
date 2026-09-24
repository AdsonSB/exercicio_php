<?php

function cadastrarProdutos()
{
    $produtos = [];

    for ($i = 1; $i <= 5; $i++) {

        echo PHP_EOL;

        $nome = readline("Produto $i: ");
        $preco = (float) readline("Preco: R$ ");
        $quantidade = (int) readline("Quantidade: ");

        $produto = [
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ];

        $produtos[] = $produto;
    }

    return $produtos;
}

function calcularValorProduto($preco, $quantidade)
{
    return $preco * $quantidade;
}

function listarEstoque($produtos)
{
    echo PHP_EOL;
    echo "===== ESTOQUE =====" . PHP_EOL;

    foreach ($produtos as $produto) {

        $valorEstoque = calcularValorProduto(
            $produto["preco"],
            $produto["quantidade"]
        );

        echo "Produto: " . $produto["nome"] . PHP_EOL;

        echo "Preco: R$ "
            . number_format($produto["preco"], 2, ',', '.')
            . PHP_EOL;

        echo "Quantidade: "
            . $produto["quantidade"]
            . PHP_EOL;

        echo "Valor em estoque: R$ "
            . number_format($valorEstoque, 2, ',', '.')
            . PHP_EOL;

        echo "------------------------" . PHP_EOL;
    }
}

function calcularValorEstoque($produtos)
{
    $total = 0;

    foreach ($produtos as $produto) {

        $total = $total + calcularValorProduto(
            $produto["preco"],
            $produto["quantidade"]
        );
    }

    return $total;
}


// Programa principal

$produtos = cadastrarProdutos();

listarEstoque($produtos);

$totalEstoque = calcularValorEstoque($produtos);

echo PHP_EOL;

echo "Valor financeiro total do estoque: R$ "
    . number_format($totalEstoque, 2, ',', '.')
    . PHP_EOL;

