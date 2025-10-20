<?php

require_once 'Product.php';
require_once 'CsvService.php';
require_once 'DatabaseService.php';
require_once 'DatabaseManager.php';
require_once 'TaskController.php';
require_once 'config.php';

use App\Services\CsvService;
use App\Services\DatabaseService;
use App\Services\DatabaseManager;
use App\Controllers\TaskController;

$config = require 'config.php';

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
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #dc3545; }
        .icon { font-size: 18px; margin-right: 8px; }
        .back-link { display: inline-block; background: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .back-link:hover { background: #545b62; }
    </style>
</head>
<body>
    <div class='container'>
        <a href='/' class='back-link'>← Вернуться на главную</a>
        <h1>🔧 Инициализация системы</h1>";
    
    echo "<div class='status'><span class='icon'>🔌</span>Подключение к базе данных...</div>\n";
    
    $dbManager = new DatabaseManager($config['database']);
    
    if (!$dbManager->testConnection()) {
        throw new \Exception("Не удалось подключиться к базе данных");
    }
    
    echo "<div class='status'><span class='icon'>✅</span>База данных '{$config['database']['dbname']}' создана/подключена</div>\n";
    echo "<div class='status'><span class='icon'>✅</span>Таблица 'product' создана/проверена</div>\n";
    
    $pdo = $dbManager->createConnection();
    $csvService = new CsvService($config['csv']['file_path']);
    $databaseService = new DatabaseService($pdo);
    $controller = new TaskController($csvService, $databaseService);
    
    $controller->executeTask2();
    
} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Ошибка подключения к базе данных:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Убедитесь, что MySQL запущен и настройки в config.php корректны.</p>";
    echo "</div>";
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Ошибка выполнения:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
echo "</div></body></html>";
