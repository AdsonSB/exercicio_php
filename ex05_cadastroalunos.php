<?php

function cadastrarAlunos()
{
    $alunos = [];

    for ($i = 1; $i <= 4; $i++) {

        echo PHP_EOL;
        echo "Aluno $i" . PHP_EOL;

        $nome = readline("Nome: ");
        $idade = (int) readline("Idade: ");
        $nota = (float) readline("Nota: ");

        $aluno = [
            "nome" => $nome,
            "idade" => $idade,
            "nota" => $nota
        ];

        $alunos[] = $aluno;
    }

    return $alunos;
}

function verificarSituacao($nota)
{
    if ($nota >= 7) {
        return "APROVADO";
    } else {
        return "REPROVADO";
    }
}

function listarAlunos($alunos)
{
    echo PHP_EOL;
    echo "===== ALUNOS =====" . PHP_EOL;

    foreach ($alunos as $aluno) {

        echo "Nome: " . $aluno["nome"] . PHP_EOL;
        echo "Idade: " . $aluno["idade"] . PHP_EOL;

        echo "Nota: "
            . number_format($aluno["nota"], 2, ',', '.')
            . PHP_EOL;

        echo "Situacao: "
            . verificarSituacao($aluno["nota"])
            . PHP_EOL;

        echo "---------------------" . PHP_EOL;
    }
}


// Programa principal

$alunos = cadastrarAlunos();

listarAlunos($alunos);

