<?php

require_once 'BoletoBancoBrasil.php';
require_once 'BoletoItau.php';

// Testando o Boleto do Banco do Brasil
$boletoBB = new BoletoBancoBrasil(15.50, '2025-06-30');

echo "<h2>Testando Boleto Banco do Brasil</h2>";
echo "Código de Barras: " . $boletoBB->gerarCodigoBarras() . "<br>";
echo "É válido? " . ($boletoBB->validar() ? 'Sim' : 'Não') . "<br>";
echo "HTML: " . $boletoBB->renderizar('html') . "<br>";
echo "PDF: " . $boletoBB->renderizar('pdf') . "<br>";

echo "<hr>";

// Testando o Boleto do Itaú (desafio)
$boletoItau = new BoletoItau(100.00, '2025-10-15');

echo "<h2>Testando Boleto Itaú</h2>";
echo "Valor Original: R$ " . $boletoItau->getValor() . "<br>";

// Aplicando juros
$boletoItau->aplicarJuros(5.0); // 5% de juros
echo "Valor com Juros (5%): R$ " . $boletoItau->getValor() . "<br>";

echo "HTML: " . $boletoItau->renderizar('html') . "<br>";