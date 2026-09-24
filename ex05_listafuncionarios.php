<?php

function cadastrarFuncionarios()
{
    $funcionarios = [];

    for ($i = 1; $i <= 5; $i++) {
        $nome = readline("Nome do funcionario $i: ");
        $funcionarios[] = $nome;
    }

    return $funcionarios;
}

function listarFuncionarios($funcionarios)
{
    echo PHP_EOL;
    echo "===== FUNCIONARIOS =====" . PHP_EOL;

    foreach ($funcionarios as $funcionario) {
        echo $funcionario . PHP_EOL;
    }
}

function contarFuncionarios($funcionarios)
{
    $quantidade = 0;

    foreach ($funcionarios as $funcionario) {
        $quantidade++;
    }

    return $quantidade;
}


// Programa principal

$funcionarios = cadastrarFuncionarios();

listarFuncionarios($funcionarios);

$total = contarFuncionarios($funcionarios);

echo PHP_EOL;
echo "Total de funcionarios: " . $total . PHP_EOL;
