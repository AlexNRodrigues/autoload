<?php

namespace App\Modelos;

/**
 * Classe Carrinho
 * Gerencia o carrinho de compras de um cliente
 */
class Carrinho {
    private array $itens = [];
    private Cliente $cliente;

    public function __construct(Cliente $cliente)
    {
        $this->cliente = $cliente;
    }

    public function adicionarItem(Produto $produto): bool
    {
        if ($produto->vender(1)) {
            $this->itens[] = $produto;
            $this->cliente->adicionarCompra($produto);
            return true;
        }
        return false;
    }

    public function getItens(): array
    {
        return $this->itens;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->itens as $produto) {
            $total += $produto->getPreco();
        }
        return $total;
    }

    public function getQuantidadeItens(): int
    {
        return count($this->itens);
    }

    public function finalizarCompra(): string
    {
        $resultado = "<div style='background-color: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        $resultado .= "<h3>Compra Finalizada!</h3>";
        $resultado .= "<p><strong>Cliente:</strong> {$this->cliente->getNome()}</p>";
        $resultado .= "<p><strong>Total de itens:</strong> {$this->getQuantidadeItens()}</p>";
        $resultado .= "<p><strong>Valor total:</strong> R$ " . number_format($this->getTotal(), 2, ',', '.') . "</p>";
        $resultado .= "</div>";
        return $resultado;
    }
}

