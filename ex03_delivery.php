<?php

// MISSÃO 05 - SISTEMA DE PEDIDO DELIVERY

// Informações automáticas
$codigoPedido = rand(1000, 9999);
$dataPedido = date("d/m/Y");


// Entrada de dados
$cliente = readline("Nome do cliente: ");

$produto = readline("Produto: ");

$valorUnitario = (float) readline(
    "Valor unitario: R$ "
);

$quantidade = (int) readline(
    "Quantidade: "
);

$formaPagamento = readline(
    "Forma de pagamento: "
);

$distancia = (float) readline(
    "Distancia da entrega em km: "
);


// Validações
if ($valorUnitario <= 0) {

    echo "ERRO: Valor unitario invalido." . PHP_EOL;

} elseif ($quantidade <= 0) {

    echo "ERRO: Quantidade invalida." . PHP_EOL;

} elseif ($distancia < 0) {

    echo "ERRO: Distancia invalida." . PHP_EOL;

} else {

    // ======================================
    // SUBTOTAL
    // ======================================

    $subtotal =
        $valorUnitario * $quantidade;


    // ======================================
    // FRETE
    // ======================================

    if ($distancia <= 3) {

        $frete = 5;

    } elseif ($distancia <= 8) {

        $frete = 10;

    } else {

        $frete = 18;
    }


    // ======================================
    // DESCONTO PELO SUBTOTAL
    // ======================================

    if ($subtotal >= 200) {

        $percentualDesconto = 10;

    } elseif ($subtotal >= 100) {

        $percentualDesconto = 5;

    } else {

        $percentualDesconto = 0;
    }


    // ======================================
    // DESCONTO ADICIONAL PARA PIX
    // ======================================

    // Comparação estrita obrigatória
    if ($formaPagamento === "pix") {

        $percentualDesconto =
            $percentualDesconto + 2;
    }


    // ======================================
    // VALOR DO DESCONTO
    // ======================================

    $valorDesconto =
        $subtotal * $percentualDesconto / 100;


    // ======================================
    // TOTAL DO PEDIDO
    // ======================================

    $totalPedido =
        $subtotal - $valorDesconto + $frete;


    // ======================================
    // COMPROVANTE
    // ======================================

    echo PHP_EOL;
    echo "====================================" . PHP_EOL;
    echo "          PEDIDO DELIVERY           " . PHP_EOL;
    echo "====================================" . PHP_EOL;

    echo "Codigo do pedido: "
        . $codigoPedido
        . PHP_EOL;

    echo "Data: "
        . $dataPedido
        . PHP_EOL;

    echo "Cliente: "
        . $cliente
        . PHP_EOL;

    echo "Produto: "
        . $produto
        . PHP_EOL;

    echo "Quantidade: "
        . $quantidade
        . PHP_EOL;

    echo "Valor unitario: R$ "
        . number_format($valorUnitario, 2, ',', '.')
        . PHP_EOL;

    echo "Subtotal: R$ "
        . number_format($subtotal, 2, ',', '.')
        . PHP_EOL;

    echo "Distancia: "
        . $distancia
        . " km"
        . PHP_EOL;

    echo "Frete: R$ "
        . number_format($frete, 2, ',', '.')
        . PHP_EOL;

    echo "Forma de pagamento: "
        . $formaPagamento
        . PHP_EOL;

    echo "Percentual de desconto: "
        . $percentualDesconto
        . "%"
        . PHP_EOL;

    echo "Valor do desconto: R$ "
        . number_format($valorDesconto, 2, ',', '.')
        . PHP_EOL;

    echo "Total do pedido: R$ "
        . number_format($totalPedido, 2, ',', '.')
        . PHP_EOL;

    echo "====================================" . PHP_EOL;
}