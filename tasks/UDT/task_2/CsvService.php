<?php

namespace App\Services;

use App\Models\Product;

class CsvService
{
    private string $csvFilePath;

    public function __construct(string $csvFilePath)
    {
        $this->csvFilePath = $csvFilePath;
    }

    public function readProducts(): array
    {
        if (!file_exists($this->csvFilePath)) {
            throw new \Exception("CSV файл не найден: {$this->csvFilePath}");
        }

        $handle = fopen($this->csvFilePath, 'r');
        if (!$handle) {
            throw new \Exception("Не удалось открыть CSV файл");
        }

        $products = [];
        $isFirstRow = true;

        while (($row = fgetcsv($handle, 1000, ';')) !== false) {
            if ($isFirstRow) {
                $isFirstRow = false;
                continue;
            }

            if (count($row) >= 4) {
                $products[] = Product::fromCsvRow($row);
            }
        }

        fclose($handle);
        return $products;
    }
}
