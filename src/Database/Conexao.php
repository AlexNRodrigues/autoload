<?php

namespace App\Database;

/**
 * Classe Conexao
 * Gerencia a conexão com o banco de dados
 */
class Conexao {
    private static ?Conexao $instance = null;
    private string $host;
    private string $dbname;
    private string $username;
    private string $password;

    private function __construct(
        string $host = 'localhost',
        string $dbname = 'loja',
        string $username = 'root',
        string $password = ''
    ) {
        $this->host = $host;
        $this->dbname = $dbname;
        $this->username = $username;
        $this->password = $password;
    }

    public static function getInstance(): Conexao
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function conectar(): \PDO
    {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $pdo = new \PDO($dsn, $this->username, $this->password);
            $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
            return $pdo;
        } catch (\PDOException $e) {
            throw new \Exception("Erro na conexão: " . $e->getMessage());
        }
    }

    public function getStatus(): string
    {
        try {
            $pdo = $this->conectar();
            return "✅ Conexão estabelecida com sucesso! (Host: {$this->host}, DB: {$this->dbname})";
        } catch (\Exception $e) {
            return "❌ Erro na conexão: " . $e->getMessage();
        }
    }
}

