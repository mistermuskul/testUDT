<?php

namespace App\Services;

use PDO;
use PDOException;

class DatabaseConnection
{
    private PDO $pdo;
    private Logger $logger;
    private array $config;

    public function __construct(array $config, Logger $logger)
    {
        $this->config = $config;
        $this->logger = $logger;
        $this->connect();
    }

    private function connect(): void
    {
        try {
            $dsn = "mysql:host={$this->config['host']};dbname={$this->config['dbname']};charset={$this->config['charset']}";
            
            $this->pdo = new PDO($dsn, $this->config['username'], $this->config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);

            $this->logger->info('Database connection established', [
                'host' => $this->config['host'],
                'database' => $this->config['dbname']
            ]);

        } catch (PDOException $e) {
            $this->logger->error('Database connection failed', [
                'error' => $e->getMessage(),
                'host' => $this->config['host'],
                'database' => $this->config['dbname']
            ]);
            throw new \Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function query(string $sql, array $params = []): array
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            $this->logger->debug('SQL query executed', [
                'sql' => $sql,
                'params' => $params,
                'row_count' => $stmt->rowCount()
            ]);

            return $stmt->fetchAll();

        } catch (PDOException $e) {
            $this->logger->error('SQL query failed', [
                'sql' => $sql,
                'params' => $params,
                'error' => $e->getMessage()
            ]);
            throw new \Exception("Query failed: " . $e->getMessage());
        }
    }

    public function execute(string $sql, array $params = []): int
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            $this->logger->debug('SQL statement executed', [
                'sql' => $sql,
                'params' => $params,
                'affected_rows' => $stmt->rowCount()
            ]);

            return $stmt->rowCount();

        } catch (PDOException $e) {
            $this->logger->error('SQL statement failed', [
                'sql' => $sql,
                'params' => $params,
                'error' => $e->getMessage()
            ]);
            throw new \Exception("Statement failed: " . $e->getMessage());
        }
    }
}
