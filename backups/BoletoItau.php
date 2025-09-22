<?php
// Fonte: [cite: 25]
require_once 'BoletoAbstrato.php';
require_once 'JurosInterface.php';

class BoletoItau extends BoletoAbstrato implements JurosInterface {
    
    // Método obrigatório para boletos do Itaú [cite: 23]
    public function aplicarJuros(float $taxa): void {
        $juros = $this->valor * ($taxa / 100);
        $this->valor += $juros;
    }
    
    // Lógica específica para o Itaú
    public function gerarCodigoBarras(): string {
        // Implementação do código de barras do Itaú
        return "código do Itaú";
    }
    
    public function validar(): bool {
        // Lógica de validação do Itaú
        return true;
    }
    
    protected function renderizarHtml(): string {
        // Lógica de renderização HTML do Itaú
        return "<div>Boleto Itaú</div>";
    }
    
    protected function renderizarPdf(): string {
        // Lógica de renderização PDF do Itaú
        return "[PDF] Boleto Itaú";
    }
}