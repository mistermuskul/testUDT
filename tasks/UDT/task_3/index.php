<?php

require_once 'Logger.php';
require_once 'DatabaseConnection.php';
require_once 'ProductRepository.php';
require_once 'ProductService.php';
require_once 'TaskController.php';
require_once __DIR__ . '/../../../config.php';

use App\Services\Logger;
use App\Services\DatabaseConnection;
use App\Repositories\ProductRepository;
use App\Services\ProductService;
use App\Controllers\TaskController;

$config = require __DIR__ . '/../../../config.php';

try {
    echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 3 - Рефакторинг</title>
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

    echo "<div class='status'><span class='icon'>🔧</span>Инициализация системы...</div>\n";

    $logger = new Logger($config['logging']['log_file'], $config['logging']['enabled']);
    $logger->info('Task 3: Starting application');

    $dbConnection = new DatabaseConnection($config['database'], $logger);
    $productRepository = new ProductRepository($dbConnection, $logger);
    $productService = new ProductService($productRepository, $logger);
    $controller = new TaskController($productService, $logger);

    echo "<div class='status'><span class='icon'>✅</span>Система инициализирована успешно</div>\n";

    $controller->executeTask3();

    $logger->info('Task 3: Application completed successfully');

} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Ошибка выполнения:</h3>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";

    if (isset($logger)) {
        $logger->error('Task 3: Application failed', ['error' => $e->getMessage()]);
    }
}
echo "</div></body></html>";
?>