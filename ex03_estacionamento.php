<?php

// MISSÃO 03 - SISTEMA DE ESTACIONAMENTO

// Informações automáticas
$numeroAtendimento = rand(1000, 9999);
$data = date("d/m/Y");


// Entrada de dados
$cliente = readline("Nome do cliente: ");
$placa = readline("Placa do veiculo: ");
$tipoVeiculo = readline("Tipo do veiculo (moto/carro/suv): ");
$horas = (float) readline("Quantidade de horas estacionadas: ");


// Validação das horas
if ($horas <= 0) {

    echo "ERRO: Quantidade de horas invalida." . PHP_EOL;

} else {

    // Definição do valor por hora
    if ($tipoVeiculo == "moto") {

        $valorHora = 5;

    } elseif ($tipoVeiculo == "carro") {

        $valorHora = 8;

    } elseif ($tipoVeiculo == "suv") {

        $valorHora = 12;

    } else {

        $valorHora = 0;
    }


    // Validação do tipo
    if ($valorHora == 0) {

        echo "ERRO: Tipo de veiculo invalido." . PHP_EOL;

    } else {

        // Cálculo do subtotal
        $subtotal = $valorHora * $horas;


        // Desconto
        if ($horas > 8) {

            $percentualDesconto = 10;

        } else {

            $percentualDesconto = 0;
        }


        // Cálculo do desconto
        $valorDesconto =
            $subtotal * $percentualDesconto / 100;


        // Total final
        $totalFinal =
            $subtotal - $valorDesconto;


        // Comprovante
        echo PHP_EOL;
        echo "====================================" . PHP_EOL;
        echo "       SISTEMA DE ESTACIONAMENTO    " . PHP_EOL;
        echo "====================================" . PHP_EOL;

        echo "Atendimento: "
            . $numeroAtendimento
            . PHP_EOL;

        echo "Data: "
            . $data
            . PHP_EOL;

        echo "Cliente: "
            . $cliente
            . PHP_EOL;

        echo "Placa: "
            . $placa
            . PHP_EOL;

        echo "Tipo: "
            . $tipoVeiculo
            . PHP_EOL;

        echo "Horas: "
            . $horas
            . PHP_EOL;

        echo "Valor por hora: R$ "
            . number_format($valorHora, 2, ',', '.')
            . PHP_EOL;

        echo "Subtotal: R$ "
            . number_format($subtotal, 2, ',', '.')
            . PHP_EOL;

        echo "Percentual de desconto: "
            . $percentualDesconto
            . "%"
            . PHP_EOL;

        echo "Valor do desconto: R$ "
            . number_format($valorDesconto, 2, ',', '.')
            . PHP_EOL;

        echo "Total final: R$ "
            . number_format($totalFinal, 2, ',', '.')
            . PHP_EOL;

        echo "====================================" . PHP_EOL;
    }
}

