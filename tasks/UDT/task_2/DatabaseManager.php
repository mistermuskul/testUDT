<?php

namespace App\Services;

use PDO;
use PDOException;

class DatabaseManager
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function createConnection(): PDO
    {
        $this->createDatabaseIfNotExists();
        
        $dsn = "mysql:host={$this->config['host']};dbname={$this->config['dbname']};charset={$this->config['charset']}";
        
        $pdo = new PDO($dsn, $this->config['username'], $this->config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);

        $this->createTableIfNotExists($pdo);
        
        return $pdo;
    }

    private function createDatabaseIfNotExists(): void
    {
        $dsn = "mysql:host={$this->config['host']};charset={$this->config['charset']}";
        
        try {
            $pdo = new PDO($dsn, $this->config['username'], $this->config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            
            $sql = "CREATE DATABASE IF NOT EXISTS `{$this->config['dbname']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $pdo->exec($sql);
            
        } catch (PDOException $e) {
            throw new \Exception("Не удалось создать базу данных: " . $e->getMessage());
        }
    }

    private function createTableIfNotExists(PDO $pdo): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS product (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            art VARCHAR(255) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            quantity INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_name_art (name, art)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        $pdo->exec($sql);
    }

    public function testConnection(): bool
    {
        try {
            $pdo = $this->createConnection();
            $pdo->query("SELECT 1");
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}
