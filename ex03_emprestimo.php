<?php

// MISSÃO 04 - SIMULADOR DE EMPRÉSTIMO

// Código automático
$codigoSimulacao = rand(1000, 9999);


// Entrada de dados
$cliente = readline("Nome do cliente: ");

$salario = (float) readline(
    "Salario mensal: R$ "
);

$valorEmprestimo = (float) readline(
    "Valor do emprestimo solicitado: R$ "
);

$quantidadeParcelas = (int) readline(
    "Quantidade de parcelas: "
);


// Validações
if ($salario <= 0) {

    echo "ERRO: Salario invalido." . PHP_EOL;

} elseif ($valorEmprestimo <= 0) {

    echo "ERRO: Valor do emprestimo invalido." . PHP_EOL;

} elseif ($quantidadeParcelas <= 0) {

    echo "ERRO: Quantidade de parcelas invalida." . PHP_EOL;

} else {

    // Cálculo da parcela
    $valorParcela =
        $valorEmprestimo / $quantidadeParcelas;


    // Limite de 30% do salário
    $limiteParcela =
        $salario * 0.30;


    // Análise
    if ($valorParcela <= $limiteParcela) {

        $resultado = "EMPRESTIMO PRE-APROVADO";

    } else {

        $resultado = "EMPRESTIMO NAO APROVADO";
    }


    // Resultado
    echo PHP_EOL;
    echo "====================================" . PHP_EOL;
    echo "       SIMULADOR DE EMPRESTIMO      " . PHP_EOL;
    echo "====================================" . PHP_EOL;

    echo "Codigo: "
        . $codigoSimulacao
        . PHP_EOL;

    echo "Cliente: "
        . $cliente
        . PHP_EOL;

    echo "Salario: R$ "
        . number_format($salario, 2, ',', '.')
        . PHP_EOL;

    echo "Valor solicitado: R$ "
        . number_format($valorEmprestimo, 2, ',', '.')
        . PHP_EOL;

    echo "Quantidade de parcelas: "
        . $quantidadeParcelas
        . PHP_EOL;

    echo "Valor da parcela: R$ "
        . number_format($valorParcela, 2, ',', '.')
        . PHP_EOL;

    echo "Limite de comprometimento: R$ "
        . number_format($limiteParcela, 2, ',', '.')
        . PHP_EOL;

    echo "Resultado: "
        . $resultado
        . PHP_EOL;

    echo "====================================" . PHP_EOL;
}

