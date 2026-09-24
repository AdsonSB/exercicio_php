<?php

// ==========================================
// AUTOTECH - ORÇAMENTO DE SERVIÇO
// ==========================================


// ==========================================
// RF01 - IDENTIFICAÇÃO DO ORÇAMENTO
// ==========================================

$numeroOrcamento = rand(1000, 9999);
$data = date("d/m/Y");

echo "========================================" . PHP_EOL;
echo "     AUTOTECH SERVICOS AUTOMOTIVOS      " . PHP_EOL;
echo "========================================" . PHP_EOL;
echo PHP_EOL;


// ==========================================
// RF02 - DADOS DO CLIENTE
// ==========================================

echo "DADOS DO CLIENTE" . PHP_EOL;
echo "----------------------------------------" . PHP_EOL;

$nomeCliente = readline("Nome do cliente: ");
$telefone = readline("Telefone: ");

echo PHP_EOL;


// ==========================================
// RF03 - DADOS DO VEICULO
// ==========================================

echo "DADOS DO VEICULO" . PHP_EOL;
echo "----------------------------------------" . PHP_EOL;

$modelo = readline("Modelo do veiculo: ");
$marca = readline("Marca: ");
$ano = (int) readline("Ano: ");
$placa = readline("Placa: ");
$quilometragem = (int) readline("Quilometragem atual: ");

echo PHP_EOL;


// ==========================================
// RF04 - DADOS DO SERVICO
// ==========================================

echo "DADOS DO SERVICO" . PHP_EOL;
echo "----------------------------------------" . PHP_EOL;

$descricaoServico = readline("Descricao do servico: ");

$valorHora = (float) readline(
    "Valor da hora de mao de obra: R$ "
);

$quantidadeHoras = (float) readline(
    "Quantidade de horas previstas: "
);


// Calculo do valor total da mao de obra

$valorMaoDeObra = $valorHora * $quantidadeHoras;

echo PHP_EOL;


// ==========================================
// RF05 - DADOS DA PECA
// ==========================================

echo "DADOS DA PECA" . PHP_EOL;
echo "----------------------------------------" . PHP_EOL;

$nomePeca = readline("Nome da peca: ");

$valorUnitarioPeca = (float) readline(
    "Valor unitario da peca: R$ "
);

$quantidadePeca = (int) readline(
    "Quantidade necessaria: "
);


// Calculo do custo das pecas

$custoPecas = $valorUnitarioPeca * $quantidadePeca;

echo PHP_EOL;


// ==========================================
// RF06 - MATERIAIS ADICIONAIS
// ==========================================

echo "MATERIAIS ADICIONAIS" . PHP_EOL;
echo "----------------------------------------" . PHP_EOL;

$materiaisAdicionais = (float) readline(
    "Valor estimado dos materiais adicionais: R$ "
);

echo PHP_EOL;


// ==========================================
// RF07 - CALCULOS DO ORCAMENTO
// ==========================================


// Calculo do valor total

$valorTotal = $valorMaoDeObra
            + $custoPecas
            + $materiaisAdicionais;


// Calculo das 3 parcelas

$valorParcela = $valorTotal / 3;


// ==========================================
// RF08 - COMPROVANTE
// ==========================================

echo PHP_EOL;

echo "========================================" . PHP_EOL;
echo "         ORCAMENTO AUTOTECH             " . PHP_EOL;
echo "========================================" . PHP_EOL;

echo "Numero do orcamento: "
    . $numeroOrcamento
    . PHP_EOL;

echo "Data: "
    . $data
    . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;


// CLIENTE

echo "DADOS DO CLIENTE" . PHP_EOL;

echo "Nome: "
    . $nomeCliente
    . PHP_EOL;

echo "Telefone: "
    . $telefone
    . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;


// VEICULO

echo "DADOS DO VEICULO" . PHP_EOL;

echo "Marca: "
    . $marca
    . PHP_EOL;

echo "Modelo: "
    . $modelo
    . PHP_EOL;

echo "Ano: "
    . $ano
    . PHP_EOL;

echo "Placa: "
    . $placa
    . PHP_EOL;

echo "Quilometragem: "
    . $quilometragem
    . " km"
    . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;


// SERVICO

echo "SERVICO" . PHP_EOL;

echo "Descricao: "
    . $descricaoServico
    . PHP_EOL;

echo "Valor da hora: R$ "
    . number_format($valorHora, 2, ',', '.')
    . PHP_EOL;

echo "Horas previstas: "
    . $quantidadeHoras
    . PHP_EOL;

echo "Valor da mao de obra: R$ "
    . number_format($valorMaoDeObra, 2, ',', '.')
    . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;


// PECA

echo "PECA" . PHP_EOL;

echo "Nome da peca: "
    . $nomePeca
    . PHP_EOL;

echo "Valor unitario: R$ "
    . number_format($valorUnitarioPeca, 2, ',', '.')
    . PHP_EOL;

echo "Quantidade: "
    . $quantidadePeca
    . PHP_EOL;

echo "Valor total das pecas: R$ "
    . number_format($custoPecas, 2, ',', '.')
    . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;


// MATERIAIS

echo "Materiais adicionais: R$ "
    . number_format($materiaisAdicionais, 2, ',', '.')
    . PHP_EOL;

echo "----------------------------------------" . PHP_EOL;


// TOTAL

echo "VALOR TOTAL: R$ "
    . number_format($valorTotal, 2, ',', '.')
    . PHP_EOL;

echo "3 parcelas de R$ "
    . number_format($valorParcela, 2, ',', '.')
    . PHP_EOL;

echo "========================================" . PHP_EOL;

