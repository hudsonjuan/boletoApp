<?php
require_once 'BoletoAbstrato.php';

class BoletoBancoBrasil extends BoletoAbstrato {
    
    public function gerarCodigoBarras(): string {
        // Formato: "001" + valor sem separadores + data no formato Ymd [cite: 14, 15]
        $valorFormatado = str_replace(['.', ','], '', (string)$this->valor);
        $dataVencimentoFormatada = (new DateTime($this->dataVencimento))->format('Ymd');
        return "001" . $valorFormatado . $dataVencimentoFormatada;
    }
    
    public function validar(): bool {
        // Retorna true se o valor for maior que zero e a data de vencimento for futura. [cite: 16]
        $dataAtual = new DateTime();
        $dataVencimento = new DateTime($this->dataVencimento);
        
        return $this->valor > 0 && $dataVencimento > $dataAtual;
    }
    
    protected function renderizarHtml(): string {
        // Retorna uma string HTML simples. [cite: 17, 18]
        return "<div>Boleto BB R$ {$this->valor} Venc: {$this->dataVencimento}</div>";
    }
    
    protected function renderizarPdf(): string {
        // Retorna uma string simulando conteúdo PDF. [cite: 19, 20]
        return "[PDF] Boleto BB R$ {$this->valor} Venc: {$this->dataVencimento}";
    }
}