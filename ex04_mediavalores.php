<?php

// ==========================================
// EXERCÍCIO 04 - MÉDIA DE VALORES
// ==========================================

// Contador de valores informados
$quantidade = 0;

// Acumulador
$soma = 0;


// Primeiro valor
$numero = (float) readline(
    "Informe um numero (0 para encerrar): "
);


// Enquanto o número for diferente de zero
while ($numero != 0) {

    // Soma o valor informado
    $soma = $soma + $numero;

    // Aumenta a quantidade
    $quantidade = $quantidade + 1;


    // Solicita o próximo número
    $numero = (float) readline(
        "Informe um numero (0 para encerrar): "
    );
}


// ==========================================
// RESULTADO
// ==========================================

// Só calcula a média se existir pelo menos um valor
if ($quantidade > 0) {

    $media = $soma / $quantidade;

    echo PHP_EOL;
    echo "================================" . PHP_EOL;
    echo "          RESULTADO             " . PHP_EOL;
    echo "================================" . PHP_EOL;

    echo "Quantidade de valores: "
        . $quantidade
        . PHP_EOL;

    echo "Soma: "
        . number_format($soma, 2, ',', '.')
        . PHP_EOL;

    echo "Media: "
        . number_format($media, 2, ',', '.')
        . PHP_EOL;

} else {

    echo PHP_EOL;
    echo "Nenhum valor valido foi informado." . PHP_EOL;
}

