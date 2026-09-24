<?php

// ==========================================
// EXERCÍCIO 02 - TABUADA
// ==========================================

// Solicita um número inteiro
$numero = (int) readline("Informe um numero para a tabuada: ");

echo PHP_EOL;
echo "TABUADA DO " . $numero . PHP_EOL;
echo "------------------------" . PHP_EOL;


// Repete de 1 até 10
for ($contador = 1; $contador <= 10; $contador++) {

    // Realiza a multiplicação
    $resultado = $numero * $contador;

    // Exibe a operação completa
    echo $numero
        . " x "
        . $contador
        . " = "
        . $resultado
        . PHP_EOL;
}

