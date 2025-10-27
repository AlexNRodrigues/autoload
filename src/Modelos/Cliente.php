<?php

namespace App\Modelos;

/**
 * Classe Cliente
 * Gerencia informações e compras de clientes
 */
class Cliente {
    private string $nome;
    private string $email;
    private array $compras = [];

    public function __construct(string $nome, string $email)
    {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function adicionarCompra(Produto $produto): void
    {
        $this->compras[] = $produto;
    }

    public function getCompras(): array
    {
        return $this->compras;
    }

    public function getTotalGasto(): float
    {
        $total = 0;
        foreach ($this->compras as $produto) {
            $total += $produto->getPreco();
        }
        return $total;
    }

    public function exibirInfo(): string
    {
        return "Cliente: {$this->nome} | Email: {$this->email} | Total gasto: R$ " . number_format($this->getTotalGasto(), 2, ',', '.');
    }
}

