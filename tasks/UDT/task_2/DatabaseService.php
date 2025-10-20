<?php

namespace App\Services;

use App\Models\Product;
use PDO;
use PDOException;

class DatabaseService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function upsertProduct(Product $product): array
    {
        $isUpdate = $this->isProductExists($product);
        
        $sql = "INSERT INTO product (name, art, price, quantity) 
                VALUES (:name, :art, :price, :quantity)
                ON DUPLICATE KEY UPDATE 
                price = VALUES(price),
                quantity = VALUES(quantity),
                updated_at = CURRENT_TIMESTAMP";

        $stmt = $this->pdo->prepare($sql);
        
        $stmt->bindValue(':name', $product->getName(), PDO::PARAM_STR);
        $stmt->bindValue(':art', $product->getArt(), PDO::PARAM_STR);
        $stmt->bindValue(':price', $product->getPrice(), PDO::PARAM_STR);
        $stmt->bindValue(':quantity', $product->getQuantity(), PDO::PARAM_INT);

        $stmt->execute();

        $affectedRows = $stmt->rowCount();

        return [
            'affected_rows' => $affectedRows,
            'is_update' => $isUpdate,
            'product' => $product
        ];
    }

    private function isProductExists(Product $product): bool
    {
        $sql = "SELECT COUNT(*) FROM product WHERE name = :name AND art = :art";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $product->getName(), PDO::PARAM_STR);
        $stmt->bindValue(':art', $product->getArt(), PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    public function getAllProducts(): array
    {
        $sql = "SELECT * FROM product ORDER BY name, art";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductCount(): int
    {
        $sql = "SELECT COUNT(*) FROM product";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchColumn();
    }

    public function clearProducts(): void
    {
        $sql = "DELETE FROM product";
        $this->pdo->exec($sql);
    }
}
