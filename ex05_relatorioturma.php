<?php

function cadastrarAlunos()
{
    $alunos = [];

    for ($i = 1; $i <= 5; $i++) {

        echo PHP_EOL;

        $nome = readline("Nome do aluno $i: ");
        $nota = (float) readline("Nota: ");

        $aluno = [
            "nome" => $nome,
            "nota" => $nota
        ];

        $alunos[] = $aluno;
    }

    return $alunos;
}

function listarAlunos($alunos)
{
    echo PHP_EOL;
    echo "===== RELATORIO =====" . PHP_EOL;

    foreach ($alunos as $aluno) {

        if ($aluno["nota"] >= 7) {
            $situacao = "APROVADO";
        } else {
            $situacao = "REPROVADO";
        }

        echo $aluno["nome"]
            . " - "
            . number_format($aluno["nota"], 2, ',', '.')
            . " - "
            . $situacao
            . PHP_EOL;
    }
}

function calcularMedia($alunos)
{
    $soma = 0;
    $quantidade = 0;

    foreach ($alunos as $aluno) {
        $soma = $soma + $aluno["nota"];
        $quantidade++;
    }

    return $soma / $quantidade;
}

function contarAprovados($alunos)
{
    $aprovados = 0;

    foreach ($alunos as $aluno) {

        if ($aluno["nota"] >= 7) {
            $aprovados++;
        }
    }

    return $aprovados;
}

function contarReprovados($alunos)
{
    $reprovados = 0;

    foreach ($alunos as $aluno) {

        if ($aluno["nota"] < 7) {
            $reprovados++;
        }
    }

    return $reprovados;
}

function mostrarResumo($media, $aprovados, $reprovados)
{
    $quantidade = $aprovados + $reprovados;

    echo PHP_EOL;
    echo "Quantidade de alunos: "
        . $quantidade
        . PHP_EOL;

    echo "Aprovados: "
        . $aprovados
        . PHP_EOL;

    echo "Reprovados: "
        . $reprovados
        . PHP_EOL;

    echo "Media da turma: "
        . number_format($media, 2, ',', '.')
        . PHP_EOL;
}


// Programa principal

$alunos = cadastrarAlunos();

listarAlunos($alunos);

$media = calcularMedia($alunos);

$aprovados = contarAprovados($alunos);

$reprovados = contarReprovados($alunos);

mostrarResumo(
    $media,
    $aprovados,
    $reprovados
);

