<?php

// ==========================================
// EXERCÍCIO 01 - CONTAGEM CRESCENTE
// ==========================================

// Solicita um número inteiro ao usuário
$numero = (int) readline("Informe um numero inteiro maior que zero: ");


// Validação
if ($numero <= 0) {

    echo "Numero invalido. Informe um numero maior que zero." . PHP_EOL;

} else {

    // Contador começa em 1
    $contador = 1;

    echo PHP_EOL;
    echo "Contagem crescente:" . PHP_EOL;


    // Enquanto o contador for menor ou igual ao número informado
    while ($contador <= $numero) {

        // Exibe o valor atual do contador
        echo $contador . PHP_EOL;

        // Incrementa o contador
        $contador = $contador + 1;
    }
}

