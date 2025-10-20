<?php

require_once 'Product.php';
require_once 'CsvService.php';
require_once 'DatabaseService.php';
require_once 'DatabaseManager.php';
require_once 'config.php';

use App\Services\CsvService;
use App\Services\DatabaseService;
use App\Services\DatabaseManager;

$config = require 'config.php';

try {
    echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Очистка таблицы</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .back-link { display: inline-block; background: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .back-link:hover { background: #545b62; }
    </style>
</head>
<body>
    <div class='container'>
        <a href='/' class='back-link'>← Вернуться на главную</a>";
    
    $dbManager = new DatabaseManager($config['database']);
    $pdo = $dbManager->createConnection();
    $databaseService = new DatabaseService($pdo);
    
    $countBefore = $databaseService->getProductCount();
    echo "<div class='status'>Товаров в таблице до очистки: <strong>{$countBefore}</strong></div>";
    
    $databaseService->clearProducts();
    
    $countAfter = $databaseService->getProductCount();
    echo "<div class='status'>Товаров в таблице после очистки: <strong>{$countAfter}</strong></div>";
    
    echo "<div class='status'>✅ Таблица очищена! Теперь можно протестировать правильную логику импорта.</div>";
    echo "<p><a href='/task_2'>Запустить импорт товаров</a></p>";
    
    echo "</div></body></html>";
    
} catch (Exception $e) {
    echo "<div style='color: red; padding: 10px; border: 1px solid red;'>";
    echo "<h3>Ошибка:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
?>
