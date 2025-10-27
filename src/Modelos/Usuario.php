<?php

namespace App\Modelos;

/**
 * Classe Usuario
 * Gerencia usuários do sistema (administradores, vendedores, etc.)
 */
class Usuario {
    private string $nome;
    private string $login;
    private string $senha;
    private string $tipo; // 'admin', 'vendedor', 'gerente'
    private bool $ativo;

    public function __construct(string $nome, string $login, string $senha, string $tipo = 'vendedor')
    {
        $this->nome = $nome;
        $this->login = $login;
        $this->senha = password_hash($senha, PASSWORD_DEFAULT);
        $this->tipo = $tipo;
        $this->ativo = true;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function desativar(): void
    {
        $this->ativo = false;
    }

    public function ativar(): void
    {
        $this->ativo = true;
    }

    public function verificarSenha(string $senha): bool
    {
        return password_verify($senha, $this->senha);
    }

    public function alterarSenha(string $senhaAntiga, string $senhaNova): bool
    {
        if ($this->verificarSenha($senhaAntiga)) {
            $this->senha = password_hash($senhaNova, PASSWORD_DEFAULT);
            return true;
        }
        return false;
    }

    public function exibirInfo(): string
    {
        $status = $this->ativo ? '✅ Ativo' : '❌ Inativo';
        return "Usuário: {$this->nome} ({$this->login}) - Tipo: {$this->tipo} - Status: {$status}";
    }
}

