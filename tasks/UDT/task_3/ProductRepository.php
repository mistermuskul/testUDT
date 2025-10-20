<?php

namespace App\Repositories;

use App\Services\DatabaseConnection;
use App\Services\Logger;

class ProductRepository
{
    private DatabaseConnection $db;
    private Logger $logger;

    public function __construct(DatabaseConnection $db, Logger $logger)
    {
        $this->db = $db;
        $this->logger = $logger;
    }

    public function getAllProducts(): array
    {
        $this->logger->info('Fetching all products');
        
        $sql = "SELECT * FROM product ORDER BY name, art";
        $products = $this->db->query($sql);
        
        $this->logger->info('Products fetched successfully', [
            'count' => count($products)
        ]);

        return $products;
    }

    public function getProductById(int $id): ?array
    {
        $this->logger->debug('Fetching product by ID', ['id' => $id]);
        
        $sql = "SELECT * FROM product WHERE id = :id";
        $products = $this->db->query($sql, ['id' => $id]);
        
        return $products[0] ?? null;
    }

    public function getProductsByName(string $name): array
    {
        $this->logger->debug('Fetching products by name', ['name' => $name]);
        
        $sql = "SELECT * FROM product WHERE name LIKE :name ORDER BY name, art";
        $products = $this->db->query($sql, ['name' => "%{$name}%"]);
        
        return $products;
    }

    public function getProductCount(): int
    {
        $sql = "SELECT COUNT(*) as count FROM product";
        $result = $this->db->query($sql);
        
        return (int)$result[0]['count'];
    }

    public function createProduct(array $data): int
    {
        $this->logger->info('Creating new product', $data);
        
        $sql = "INSERT INTO product (name, art, price, quantity) VALUES (:name, :art, :price, :quantity)";
        $this->db->execute($sql, $data);
        
        $this->logger->info('Product created successfully', $data);
        
        return $this->db->getConnection()->lastInsertId();
    }

    public function updateProduct(int $id, array $data): bool
    {
        $this->logger->info('Updating product', array_merge(['id' => $id], $data));
        
        $sql = "UPDATE product SET name = :name, art = :art, price = :price, quantity = :quantity WHERE id = :id";
        $data['id'] = $id;
        
        $affectedRows = $this->db->execute($sql, $data);
        
        if ($affectedRows > 0) {
            $this->logger->info('Product updated successfully', ['id' => $id]);
            return true;
        }
        
        $this->logger->warning('Product update failed - no rows affected', ['id' => $id]);
        return false;
    }

    public function deleteProduct(int $id): bool
    {
        $this->logger->info('Deleting product', ['id' => $id]);
        
        $sql = "DELETE FROM product WHERE id = :id";
        $affectedRows = $this->db->execute($sql, ['id' => $id]);
        
        if ($affectedRows > 0) {
            $this->logger->info('Product deleted successfully', ['id' => $id]);
            return true;
        }
        
        $this->logger->warning('Product deletion failed - no rows affected', ['id' => $id]);
        return false;
    }
}
