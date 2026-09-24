<?php

$movimentacoes = [
    [
        "tipo" => "deposito",
        "valor" => 1000
    ],
    [
        "tipo" => "saque",
        "valor" => 250
    ],
    [
        "tipo" => "deposito",
        "valor" => 500
    ],
    [
        "tipo" => "saque",
        "valor" => 100
    ]
];


function listarExtrato($movimentacoes)
{
    echo "===== EXTRATO =====" . PHP_EOL;

    foreach ($movimentacoes as $movimentacao) {

        echo $movimentacao["tipo"]
            . " - R$ "
            . number_format(
                $movimentacao["valor"],
                2,
                ',',
                '.'
            )
            . PHP_EOL;
    }
}

function calcularDepositos($movimentacoes)
{
    $total = 0;

    foreach ($movimentacoes as $movimentacao) {

        if ($movimentacao["tipo"] == "deposito") {
            $total = $total + $movimentacao["valor"];
        }
    }

    return $total;
}

function calcularSaques($movimentacoes)
{
    $total = 0;

    foreach ($movimentacoes as $movimentacao) {

        if ($movimentacao["tipo"] == "saque") {
            $total = $total + $movimentacao["valor"];
        }
    }

    return $total;
}

function calcularSaldo($movimentacoes)
{
    $depositos = calcularDepositos($movimentacoes);
    $saques = calcularSaques($movimentacoes);

    return $depositos - $saques;
}


// Programa principal

listarExtrato($movimentacoes);

$depositos = calcularDepositos($movimentacoes);
$saques = calcularSaques($movimentacoes);
$saldo = calcularSaldo($movimentacoes);

echo PHP_EOL;

echo "Total depositado: R$ "
    . number_format($depositos, 2, ',', '.')
    . PHP_EOL;

echo "Total sacado: R$ "
    . number_format($saques, 2, ',', '.')
    . PHP_EOL;

echo "Saldo final: R$ "
    . number_format($saldo, 2, ',', '.')
    . PHP_EOL;

