<?php

// MISSÃO 01 - CLASSIFICAÇÃO ETÁRIA

$nome = readline("Digite o nome: ");
$idade = (int) readline("Digite a idade: ");

if ($idade <= 0) {
    $classificacao = "IDADE INVALIDA";

} elseif ($idade < 12) {
    $classificacao = "CRIANCA";

} elseif ($idade <= 17) {
    $classificacao = "ADOLESCENTE";

} elseif ($idade <= 59) {
    $classificacao = "ADULTO";

} else {
    $classificacao = "IDOSO";
}

echo PHP_EOL;
echo "==============================" . PHP_EOL;
echo "    CLASSIFICACAO ETARIA      " . PHP_EOL;
echo "==============================" . PHP_EOL;

echo "Nome: " . $nome . PHP_EOL;
echo "Idade: " . $idade . PHP_EOL;
echo "Classificacao: " . $classificacao . PHP_EOL;

