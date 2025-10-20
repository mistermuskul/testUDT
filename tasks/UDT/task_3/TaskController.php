<?php

namespace App\Controllers;

use App\Services\DatabaseConnection;
use App\Services\Logger;
use App\Repositories\ProductRepository;
use App\Services\ProductService;

class TaskController
{
    private ProductService $productService;
    private Logger $logger;

    public function __construct(ProductService $productService, Logger $logger)
    {
        $this->productService = $productService;
        $this->logger = $logger;
    }

    public function executeTask3(): void
    {
        try {
            echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 3 - Рефакторинг легаси-кода</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        h3 { color: #666; }
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #dc3545; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #17a2b8; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .summary { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .summary p { margin: 5px 0; font-size: 16px; }
        .icon { font-size: 18px; margin-right: 8px; }
        .back-link { display: inline-block; background: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .back-link:hover { background: #545b62; }
        .code-block { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #6c757d; font-family: monospace; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Задание 3: Рефакторинг легаси-кода</h1>";
            
            $this->displayLegacyCode();
            $this->displayRefactoredCode();
            $this->displayProducts();
            $this->displayStatistics();
            $this->displayLogs();
            
            echo "</div></body></html>";
            
        } catch (\Exception $e) {
            echo "<div class='error'>";
            echo "<h3>❌ Ошибка выполнения:</h3>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "</div>";
        }
    }

    private function displayLegacyCode(): void
    {
        echo "<h2>Исходный легаси-код</h2>\n";
        echo "<div class='code-block'>";
        echo "<strong>Проблемы в исходном коде:</strong><br>";
        echo "• Использование mysqli без обработки ошибок<br>";
        echo "• Отсутствие логирования<br>";
        echo "• Нарушение принципов SOLID<br>";
        echo "• Дублирование кода<br>";
        echo "• Отсутствие валидации данных<br>";
        echo "</div>\n";
        
        echo "<div class='code-block'>";
        echo htmlspecialchars('<?php
$db = new mysqli(\'localhost\', \'user\', \'pass\', \'db\');
if (!$db) { die(\'Ошибка\'); }
$result = $db->query("SELECT * FROM product");
while ($row = $result->fetch_assoc()) {
    echo $row[\'name\'];
}');
        echo "</div>\n";
    }

    private function displayRefactoredCode(): void
    {
        echo "<h2>Рефакторинг с применением SOLID, DRY, OOP</h2>\n";
        
        echo "<div class='info'>";
        echo "<h3>Что было исправлено:</h3>";
        echo "• Заменен mysqli на PDO с обработкой ошибок<br>";
        echo "• Добавлено централизованное логирование<br>";
        echo "• Применены принципы SOLID, DRY, OOP<br>";
        echo "• Создана модульная архитектура<br>";
        echo "• Добавлена валидация данных<br>";
        echo "</div>\n";
    }

    private function displayProducts(): void
    {
        echo "<h2>Товары в базе данных</h2>\n";
        
        try {
            $products = $this->productService->getAllProducts();
            
            if (empty($products)) {
                echo "<div class='info'>";
                echo "В базе данных нет товаров. Запустите задание 2 для импорта товаров.";
                echo "</div>";
                return;
            }
            
            echo "<table>\n";
            echo "<thead><tr><th>ID</th><th>Название</th><th>Артикул</th><th>Цена</th><th>Количество</th><th>Создан</th><th>Обновлен</th></tr></thead>\n";
            echo "<tbody>\n";
            
            foreach ($products as $product) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($product['id']) . "</td>";
                echo "<td>" . htmlspecialchars($product['name']) . "</td>";
                echo "<td>" . htmlspecialchars($product['art']) . "</td>";
                echo "<td>" . number_format($product['price'], 2, ',', ' ') . " ₽</td>";
                echo "<td>" . $product['quantity'] . "</td>";
                echo "<td>" . date('d.m.Y H:i', strtotime($product['created_at'])) . "</td>";
                echo "<td>" . date('d.m.Y H:i', strtotime($product['updated_at'])) . "</td>";
                echo "</tr>\n";
            }
            
            echo "</tbody></table>\n";
            
        } catch (\Exception $e) {
            echo "<div class='error'>";
            echo "Ошибка получения товаров: " . htmlspecialchars($e->getMessage());
            echo "</div>";
        }
    }

    private function displayStatistics(): void
    {
        echo "<h2>Статистика товаров</h2>\n";
        
        try {
            $statistics = $this->productService->getProductStatistics();
            
            echo "<div class='summary'>\n";
            echo "<p><strong>Всего товаров:</strong> {$statistics['total_products']}</p>\n";
            echo "<p><strong>Общая стоимость:</strong> " . number_format($statistics['total_value'], 2, ',', ' ') . " ₽</p>\n";
            echo "<p><strong>Общее количество:</strong> {$statistics['total_quantity']}</p>\n";
            echo "<p><strong>Средняя цена:</strong> " . number_format($statistics['average_price'], 2, ',', ' ') . " ₽</p>\n";
            echo "</div>\n";
            
        } catch (\Exception $e) {
            echo "<div class='error'>";
            echo "Ошибка получения статистики: " . htmlspecialchars($e->getMessage());
            echo "</div>";
        }
    }

    private function displayLogs(): void
    {
        echo "<h2>Логи приложения</h2>\n";
        
        try {
            $logFile = __DIR__ . '/../../../logs/app.log';
            
            if (!file_exists($logFile)) {
                echo "<div class='info'>";
                echo "Лог-файл не найден. Логирование может быть отключено.";
                echo "</div>";
                return;
            }
            
            $logs = file_get_contents($logFile);
            
            if (empty($logs)) {
                echo "<div class='info'>";
                echo "Лог-файл пуст.";
                echo "</div>";
                return;
            }
            
            $logLines = array_reverse(array_filter(explode("\n", $logs)));
            $recentLogs = array_slice($logLines, 0, 50);
            
            echo "<div class='code-block'>";
            echo "<h3>Последние 50 записей логов:</h3>";
            echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; font-size: 12px; max-height: 400px;'>";
            
            foreach ($recentLogs as $log) {
                if (!empty(trim($log))) {
                    $log = htmlspecialchars($log);
                    
                    if (strpos($log, 'ERROR') !== false) {
                        echo "<span style='color: #dc3545; font-weight: bold;'>{$log}</span>\n";
                    } elseif (strpos($log, 'WARNING') !== false) {
                        echo "<span style='color: #ffc107; font-weight: bold;'>{$log}</span>\n";
                    } elseif (strpos($log, 'INFO') !== false) {
                        echo "<span style='color: #17a2b8;'>{$log}</span>\n";
                    } elseif (strpos($log, 'DEBUG') !== false) {
                        echo "<span style='color: #6c757d;'>{$log}</span>\n";
                    } else {
                        echo "{$log}\n";
                    }
                }
            }
            
            echo "</pre>";
            echo "</div>";
            
        } catch (\Exception $e) {
            echo "<div class='error'>";
            echo "Ошибка чтения логов: " . htmlspecialchars($e->getMessage());
            echo "</div>";
        }
    }
}
