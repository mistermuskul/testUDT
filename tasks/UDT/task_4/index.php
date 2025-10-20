<?php

require_once 'Deal.php';
require_once 'DealService.php';
require_once 'TaskController.php';

use App\Models\Deal;
use App\Services\DealService;
use App\Controllers\TaskController;

try {
    echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 4 - Фильтрация сделок</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #dc3545; }
        .back-link { display: inline-block; background: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .back-link:hover { background: #545b62; }
    </style>
</head>
<body>
    <div class='container'>
        <a href='/' class='back-link'>← Вернуться на главную</a>";
    
    echo "<div class='status'>Инициализация системы...</div>\n";
    
    $jsonFile = __DIR__ . '/mock_deals.json';
    $dealService = new DealService($jsonFile);
    $controller = new TaskController($dealService);
    
    echo "<div class='status'>Система инициализирована успешно</div>\n";
    
    $controller->executeTask4();
    
} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>Ошибка выполнения:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
echo "</div></body></html>";
?>
