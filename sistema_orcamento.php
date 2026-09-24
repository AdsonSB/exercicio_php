<?php

// =============================================
// SENAC TOUR - SISTEMA DE ORÇAMENTO DE VIAGEM
// =============================================

echo "========================================" . PHP_EOL;
echo "           SENAC TOUR" . PHP_EOL;
echo "     ORÇAMENTO DE VIAGEM" . PHP_EOL;
echo "========================================" . PHP_EOL;

// =============================================
// ENTRADA DE DADOS
// =============================================

$cliente = readline("Nome do cliente: ");

$origem = readline("Cidade de origem: ");

$destino = readline("Cidade de destino: ");

$viajantes = (int) readline("Quantidade de viajantes: ");

$dias = (int) readline("Quantidade de dias da viagem: ");

$valorPassagem = (float) readline("Valor da passagem por pessoa: R$ ");

$valorDiaria = (float) readline("Valor da diária da hospedagem: R$ ");

$valorAlimentacao = (float) readline("Valor diário da alimentação por pessoa: R$ ");

$valorTransporte = (float) readline("Valor diário do transporte local: R$ ");

$valorPasseio = (float) readline("Valor do passeio por pessoa: R$ ");


// =============================================
// PROCESSAMENTO
// =============================================

// Passagem: valor por pessoa × quantidade de viajantes
$totalPassagens = $valorPassagem * $viajantes;

// Hospedagem: valor da diária × quantidade de dias
$totalHospedagem = $valorDiaria * $dias;

// Alimentação:
// valor por pessoa × dias × quantidade de viajantes
$totalAlimentacao = $valorAlimentacao * $dias * $viajantes;

// Transporte:
// valor diário × quantidade de dias
$totalTransporte = $valorTransporte * $dias;

// Passeio:
// valor por pessoa × quantidade de viajantes
$totalPasseios = $valorPasseio * $viajantes;


// Soma de todos os gastos
$totalViagem =
    $totalPassagens +
    $totalHospedagem +
    $totalAlimentacao +
    $totalTransporte +
    $totalPasseios;


// Calcula o valor médio por viajante
$valorPorViajante = $totalViagem / $viajantes;


// =============================================
// NÚMERO DO ORÇAMENTO E DATA
// =============================================

$numeroOrcamento = rand(1000, 9999);

$data = date("d/m/Y");


// =============================================
// SAÍDA DO ORÇAMENTO
// =============================================

echo PHP_EOL;

echo "========================================" . PHP_EOL;
echo "          ORÇAMENTO SENAC TOUR" . PHP_EOL;
echo "========================================" . PHP_EOL;

echo "Número do orçamento: " . $numeroOrcamento . PHP_EOL;

echo "Data: " . $data . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;

echo "Cliente: " . $cliente . PHP_EOL;

echo "Trajeto: " . $origem . " -> " . $destino . PHP_EOL;

echo "Quantidade de viajantes: " . $viajantes . PHP_EOL;

echo "Quantidade de dias: " . $dias . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;

echo "Total das passagens: R$ " .
    number_format($totalPassagens, 2, ',', '.') .
    PHP_EOL;

echo "Total da hospedagem: R$ " .
    number_format($totalHospedagem, 2, ',', '.') .
    PHP_EOL;

echo "Total da alimentação: R$ " .
    number_format($totalAlimentacao, 2, ',', '.') .
    PHP_EOL;

echo "Total do transporte: R$ " .
    number_format($totalTransporte, 2, ',', '.') .
    PHP_EOL;

echo "Total dos passeios: R$ " .
    number_format($totalPasseios, 2, ',', '.') .
    PHP_EOL;

echo "----------------------------------------" . PHP_EOL;

echo "VALOR TOTAL DA VIAGEM: R$ " .
    number_format($totalViagem, 2, ',', '.') .
    PHP_EOL;

echo "VALOR MÉDIO POR VIAJANTE: R$ " .
    number_format($valorPorViajante, 2, ',', '.') .
    PHP_EOL;

echo "========================================" . PHP_EOL;

echo "Obrigado por escolher a Senac Tour!" . PHP_EOL;