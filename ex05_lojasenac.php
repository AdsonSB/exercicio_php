<?php

function cadastrarProdutos()
{
    $produtos = [];

    for ($i = 1; $i <= 5; $i++) {

        echo PHP_EOL;
        echo "Produto $i" . PHP_EOL;

        $nome = readline("Nome: ");

        $preco = (float) readline(
            "Preco: R$ "
        );

        $quantidade = (int) readline(
            "Quantidade: "
        );

        $produto = [
            "nome" => $nome,
            "preco" => $preco,
            "quantidade" => $quantidade
        ];

        $produtos[] = $produto;
    }

    return $produtos;
}

function listarProdutos($produtos)
{
    echo PHP_EOL;
    echo "========= LOJA SENAC =========" . PHP_EOL;
    echo "PRODUTOS" . PHP_EOL;

    foreach ($produtos as $produto) {

        echo $produto["nome"] . PHP_EOL;

        echo "Preco: R$ "
            . number_format($produto["preco"], 2, ',', '.')
            . PHP_EOL;

        echo "Estoque: "
            . $produto["quantidade"]
            . PHP_EOL;

        echo "------------------------" . PHP_EOL;
    }
}

function contarProdutos($produtos)
{
    $quantidade = 0;

    foreach ($produtos as $produto) {
        $quantidade++;
    }

    return $quantidade;
}

function contarUnidades($produtos)
{
    $total = 0;

    foreach ($produtos as $produto) {
        $total = $total + $produto["quantidade"];
    }

    return $total;
}

function calcularValorEstoque($produtos)
{
    $total = 0;

    foreach ($produtos as $produto) {

        $valorProduto =
            $produto["preco"]
            * $produto["quantidade"];

        $total = $total + $valorProduto;
    }

    return $total;
}

function encontrarProdutoMaisCaro($produtos)
{
    $maisCaro = $produtos[0];

    foreach ($produtos as $produto) {

        if ($produto["preco"] > $maisCaro["preco"]) {

            $maisCaro = $produto;
        }
    }

    return $maisCaro;
}

function listarEstoqueBaixo($produtos)
{
    echo PHP_EOL;
    echo "PRODUTOS COM ESTOQUE BAIXO" . PHP_EOL;

    foreach ($produtos as $produto) {

        if ($produto["quantidade"] < 5) {

            echo $produto["nome"] . PHP_EOL;
        }
    }
}

function listarProdutosCaros($produtos)
{
    echo PHP_EOL;
    echo "PRODUTOS ACIMA DE R$ 100" . PHP_EOL;

    foreach ($produtos as $produto) {

        if ($produto["preco"] > 100) {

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

$quantidadeProdutos = contarProdutos($produtos);

$totalUnidades = contarUnidades($produtos);

$valorEstoque = calcularValorEstoque($produtos);

$maisCaro = encontrarProdutoMaisCaro($produtos);

echo PHP_EOL;
echo "==============================" . PHP_EOL;

echo "Produtos cadastrados: "
    . $quantidadeProdutos
    . PHP_EOL;

echo "Unidades em estoque: "
    . $totalUnidades
    . PHP_EOL;

echo "Valor do estoque: R$ "
    . number_format($valorEstoque, 2, ',', '.')
    . PHP_EOL;

echo "Produto mais caro: "
    . $maisCaro["nome"]
    . " - R$ "
    . number_format($maisCaro["preco"], 2, ',', '.')
    . PHP_EOL;

listarEstoqueBaixo($produtos);

listarProdutosCaros($produtos);

