<?php

namespace App\Models;

class Product
{
    private string $name;
    private string $art;
    private float $price;
    private int $quantity;

    public function __construct(string $name, string $art, float $price, int $quantity)
    {
        $this->name = $name;
        $this->art = $art;
        $this->price = $price;
        $this->quantity = $quantity;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getArt(): string
    {
        return $this->art;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getUniqueKey(): string
    {
        return $this->name . '|' . $this->art;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'art' => $this->art,
            'price' => $this->price,
            'quantity' => $this->quantity
        ];
    }

    public static function fromCsvRow(array $row): self
    {
        return new self(
            trim($row[0]),
            trim($row[1]),
            (float)str_replace(',', '.', $row[2]),
            (int)$row[3]
        );
    }
}
