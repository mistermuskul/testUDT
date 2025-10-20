<?php

namespace App\Controllers;

use App\Services\CsvService;
use App\Services\DatabaseService;

class TaskController
{
    private CsvService $csvService;
    private DatabaseService $databaseService;

    public function __construct(CsvService $csvService, DatabaseService $databaseService)
    {
        $this->csvService = $csvService;
        $this->databaseService = $databaseService;
    }

    public function executeTask2(): void
    {
        try {
            echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 2 - Импорт товаров</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        h3 { color: #666; }
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #dc3545; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .added { color: #28a745; font-weight: bold; }
        .updated { color: #007bff; font-weight: bold; }
        .error-row { color: #dc3545; font-weight: bold; }
        .summary { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .summary p { margin: 5px 0; font-size: 16px; }
        .icon { font-size: 18px; margin-right: 8px; }
    </style>
</head>
<body>
    <div class='container'>";
            
            echo "<h1>📦 Задание 2: Импорт товаров из CSV</h1>\n";
            
            $products = $this->csvService->readProducts();
            echo "<div class='status'><span class='icon'>📄</span>Прочитано товаров из CSV: <strong>" . count($products) . "</strong></div>\n";
            
            $results = $this->processProducts($products);
            $this->displayResults($results);
            
            echo "</div></body></html>";
            
        } catch (\Exception $e) {
            echo "<div class='error'>";
            echo "<h3>❌ Ошибка выполнения:</h3>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "</div>";
        }
    }

    private function processProducts(array $products): array
    {
        $results = [
            'added' => 0,
            'updated' => 0,
            'errors' => 0,
            'details' => []
        ];

        foreach ($products as $product) {
            try {
                $result = $this->databaseService->upsertProduct($product);
                
                if ($result['is_update']) {
                    $results['updated']++;
                    $results['details'][] = [
                        'action' => 'updated',
                        'product' => $product,
                        'message' => "Обновлен: {$product->getName()} ({$product->getArt()})"
                    ];
                } else {
                    $results['added']++;
                    $results['details'][] = [
                        'action' => 'added',
                        'product' => $product,
                        'message' => "Добавлен: {$product->getName()} ({$product->getArt()})"
                    ];
                }
                
            } catch (\Exception $e) {
                $results['errors']++;
                $results['details'][] = [
                    'action' => 'error',
                    'product' => $product,
                    'message' => "Ошибка: {$product->getName()} ({$product->getArt()}) - " . $e->getMessage()
                ];
            }
        }

        return $results;
    }

    private function displayResults(array $results): void
    {
        echo "<h2>📊 Результаты импорта</h2>\n";
        
        echo "<div class='summary'>\n";
        echo "<p><span class='icon'>✅</span><strong>Добавлено новых записей:</strong> <span class='added'>{$results['added']}</span></p>\n";
        echo "<p><span class='icon'>🔄</span><strong>Обновлено существующих записей:</strong> <span class='updated'>{$results['updated']}</span></p>\n";
        echo "<p><span class='icon'>❌</span><strong>Ошибок:</strong> <span class='error-row'>{$results['errors']}</span></p>\n";
        echo "</div>\n";

        echo "<h3>📋 Детали операций</h3>\n";
        echo "<table>\n";
        echo "<thead><tr><th>Действие</th><th>Название</th><th>Артикул</th><th>Цена</th><th>Количество</th><th>Статус</th></tr></thead>\n";
        echo "<tbody>\n";
        
        foreach ($results['details'] as $detail) {
            $product = $detail['product'];
            $actionClass = match($detail['action']) {
                'added' => 'added',
                'updated' => 'updated',
                'error' => 'error-row',
                default => ''
            };
            
            echo "<tr>";
            echo "<td class='{$actionClass}'>" . strtoupper($detail['action']) . "</td>";
            echo "<td>" . htmlspecialchars($product->getName()) . "</td>";
            echo "<td>" . htmlspecialchars($product->getArt()) . "</td>";
            echo "<td>" . number_format($product->getPrice(), 2, ',', ' ') . " ₽</td>";
            echo "<td>" . $product->getQuantity() . "</td>";
            echo "<td>" . htmlspecialchars($detail['message']) . "</td>";
            echo "</tr>\n";
        }
        
        echo "</tbody></table>\n";

        $totalProducts = $this->databaseService->getProductCount();
        echo "<div class='status'><span class='icon'>📦</span><strong>Всего товаров в базе данных:</strong> {$totalProducts}</div>\n";
    }
}
