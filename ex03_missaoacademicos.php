<?php

// MISSÃO 02 - SITUAÇÃO ACADÊMICA

$nome = readline("Nome do aluno: ");
$nota1 = (float) readline("Primeira nota: ");
$nota2 = (float) readline("Segunda nota: ");
$frequencia = (float) readline("Frequencia (%): ");


// Validação das notas
if (
    $nota1 < 0 || $nota1 > 10 ||
    $nota2 < 0 || $nota2 > 10
) {

    echo "ERRO: Nota invalida." . PHP_EOL;

} elseif ($frequencia < 0 || $frequencia > 100) {

    echo "ERRO: Frequencia invalida." . PHP_EOL;

} else {

    // Cálculo da média
    $media = ($nota1 + $nota2) / 2;


    // Verificação da situação acadêmica
    if ($frequencia < 75) {

        $situacao = "REPROVADO POR FREQUENCIA";

    } elseif ($media >= 7) {

        $situacao = "APROVADO";

    } elseif ($media >= 4) {

        $situacao = "RECUPERACAO";

    } else {

        $situacao = "REPROVADO POR NOTA";
    }


    // Resultado
    echo PHP_EOL;
    echo "================================" . PHP_EOL;
    echo "      SITUACAO ACADEMICA        " . PHP_EOL;
    echo "================================" . PHP_EOL;

    echo "Aluno: " . $nome . PHP_EOL;

    echo "Nota 1: "
        . number_format($nota1, 2, ',', '.')
        . PHP_EOL;

    echo "Nota 2: "
        . number_format($nota2, 2, ',', '.')
        . PHP_EOL;

    echo "Media: "
        . number_format($media, 2, ',', '.')
        . PHP_EOL;

    echo "Frequencia: "
        . number_format($frequencia, 2, ',', '.')
        . "%"
        . PHP_EOL;

    echo "Situacao: " . $situacao . PHP_EOL;
}

