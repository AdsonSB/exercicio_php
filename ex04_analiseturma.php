<?php

// ==========================================
// EXERCÍCIO 05 - ANÁLISE DA TURMA
// ==========================================

// Solicita a quantidade de alunos
$quantidadeAlunos = (int) readline(
    "Quantidade de alunos: "
);


// Validação
if ($quantidadeAlunos <= 0) {

    echo "Quantidade de alunos invalida." . PHP_EOL;

} else {

    // Acumulador das notas
    $somaNotas = 0;

    // Contadores
    $aprovados = 0;
    $reprovados = 0;

    // Variáveis para maior e menor nota
    $maiorNota = 0;
    $menorNota = 0;


    // ==========================================
    // REPETIÇÃO DOS ALUNOS
    // ==========================================

    for ($contador = 1; $contador <= $quantidadeAlunos; $contador++) {

        echo PHP_EOL;
        echo "Aluno " . $contador . PHP_EOL;
        echo "------------------------" . PHP_EOL;

        $nome = readline("Nome: ");

        $nota = (float) readline("Nota: ");


        // Soma a nota no acumulador
        $somaNotas = $somaNotas + $nota;


        // ======================================
        // MAIOR E MENOR NOTA
        // ======================================

        // No primeiro aluno, a nota será
        // usada como maior e menor nota inicial
        if ($contador == 1) {

            $maiorNota = $nota;
            $menorNota = $nota;

        } else {

            // Verifica maior nota
            if ($nota > $maiorNota) {

                $maiorNota = $nota;
            }

            // Verifica menor nota
            if ($nota < $menorNota) {

                $menorNota = $nota;
            }
        }


        // ======================================
        // APROVADO OU REPROVADO
        // ======================================

        if ($nota >= 7) {

            $aprovados = $aprovados + 1;

        } else {

            $reprovados = $reprovados + 1;
        }
    }


    // ==========================================
    // CÁLCULO DA MÉDIA
    // ==========================================

    $mediaTurma =
        $somaNotas / $quantidadeAlunos;


    // ==========================================
    // RESULTADO FINAL
    // ==========================================

    echo PHP_EOL;
    echo "================================" . PHP_EOL;
    echo "       ANALISE DA TURMA         " . PHP_EOL;
    echo "================================" . PHP_EOL;

    echo "Media da turma: "
        . number_format($mediaTurma, 2, ',', '.')
        . PHP_EOL;

    echo "Maior nota: "
        . number_format($maiorNota, 2, ',', '.')
        . PHP_EOL;

    echo "Menor nota: "
        . number_format($menorNota, 2, ',', '.')
        . PHP_EOL;

    echo "Aprovados: "
        . $aprovados
        . PHP_EOL;

    echo "Reprovados: "
        . $reprovados
        . PHP_EOL;
}

