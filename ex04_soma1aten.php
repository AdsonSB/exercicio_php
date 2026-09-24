<?php

// ==========================================
// EXERCÍCIO 03 - SOMA DE 1 ATÉ N
// ==========================================

// Entrada
$numero = (int) readline("Informe um numero inteiro positivo: ");


// Validação
if ($numero <= 0) {

    echo "Numero invalido. Informe um numero maior que zero." . PHP_EOL;

} else {

    // Variável acumuladora
    $soma = 0;


    // Percorre de 1 até o número informado
    for ($contador = 1; $contador <= $numero; $contador++) {

        // Soma o valor atual ao acumulador
        $soma = $soma + $contador;
    }


    // Resultado
    echo PHP_EOL;

    echo "A soma de 1 ate "
        . $numero
        . " e "
        . $soma
        . "."
        . PHP_EOL;
}

