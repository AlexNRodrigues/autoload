<?php

namespace App\Modelos;

/**
 * Classe Produto
 * Gerencia informações de produtos e controle de estoque
 */
class Produto {
    private string $nome;
    private float $preco;
    private string $categoria;
    private int $estoque;

    public function __construct(string $nome, float $preco, string $categoria, int $estoque)
    {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->categoria = $categoria;
        $this->estoque = $estoque;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getEstoque(): int
    {
        return $this->estoque;
    }

    public function vender(int $quantidade = 1): bool
    {
        if ($this->estoque >= $quantidade) {
            $this->estoque -= $quantidade;
            return true;
        }
        return false;
    }

    public function exibirInfo(): string
    {
        return "{$this->nome} - R$ " . number_format($this->preco, 2, ',', '.') . " - {$this->categoria} - Estoque: {$this->estoque}";
    }
}

