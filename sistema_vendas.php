<?php

// ==========================================
// PRODUTOS CADASTRADOS
// ==========================================

$produtos = [
    [
        "nome" => "Notebook",
        "preco" => 3500
    ],
    [
        "nome" => "Mouse",
        "preco" => 80
    ],
    [
        "nome" => "Teclado",
        "preco" => 150
    ]
];


// ==========================================
// VENDAS REALIZADAS
// ==========================================

$vendas = [
    [
        "produto" => "Notebook",
        "quantidade" => 2
    ],
    [
        "produto" => "Mouse",
        "quantidade" => 5
    ],
    [
        "produto" => "Teclado",
        "quantidade" => 3
    ]
];


// ==========================================
// BUSCAR PRODUTO
// ==========================================

function buscarProduto($nomeProduto, $produtos)
{
    foreach ($produtos as $produto) {

        if ($produto["nome"] == $nomeProduto) {

            return $produto;
        }
    }

    return null;
}


// ==========================================
// CALCULAR UMA VENDA
// ==========================================

function calcularVenda($preco, $quantidade)
{
    return $preco * $quantidade;
}


// ==========================================
// LISTAR VENDAS
// ==========================================

function listarVendas($vendas, $produtos)
{
    echo "========== VENDAS ==========" . PHP_EOL;

    foreach ($vendas as $venda) {

        $produto = buscarProduto(
            $venda["produto"],
            $produtos
        );


        if ($produto != null) {

            $totalVenda = calcularVenda(
                $produto["preco"],
                $venda["quantidade"]
            );


            echo $produto["nome"] . PHP_EOL;

            echo "Quantidade: "
                . $venda["quantidade"]
                . PHP_EOL;

            echo "Valor unitario: R$ "
                . number_format(
                    $produto["preco"],
                    2,
                    ',',
                    '.'
                )
                . PHP_EOL;

            echo "Total: R$ "
                . number_format(
                    $totalVenda,
                    2,
                    ',',
                    '.'
                )
                . PHP_EOL;

            echo "----------------------------" . PHP_EOL;
        }
    }
}


// ==========================================
// CALCULAR FATURAMENTO
// ==========================================

function calcularFaturamento($vendas, $produtos)
{
    $faturamento = 0;

    foreach ($vendas as $venda) {

        $produto = buscarProduto(
            $venda["produto"],
            $produtos
        );


        if ($produto != null) {

            $totalVenda = calcularVenda(
                $produto["preco"],
                $venda["quantidade"]
            );

            $faturamento =
                $faturamento + $totalVenda;
        }
    }

    return $faturamento;
}


// ==========================================
// MOSTRAR RELATÓRIO
// ==========================================

function mostrarRelatorio($vendas, $produtos)
{
    listarVendas($vendas, $produtos);

    $faturamento =
        calcularFaturamento(
            $vendas,
            $produtos
        );

    echo "============================" . PHP_EOL;

    echo "Faturamento: R$ "
        . number_format(
            $faturamento,
            2,
            ',',
            '.'
        )
        . PHP_EOL;
}


// ==========================================
// PROGRAMA PRINCIPAL
// ==========================================

mostrarRelatorio(
    $vendas,
    $produtos
);

