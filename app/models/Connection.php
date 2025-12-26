<?php

namespace app\models;

use PDO;
use PDOException;

abstract class Connection
{
    private string $dsn  = 'mysql:host=localhost;dbname=mvc;charset=utf8';
    private string $user = 'root';
    private string $pass = '';

    protected function connect(): PDO
    {
        try {
            $conn = new PDO($this->dsn, $this->user, $this->pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn; // ✅ ESSENCIAL
        } catch (PDOException $e) {
            throw new PDOException('Erro de conexão: ' . $e->getMessage());
        }
    }
}
