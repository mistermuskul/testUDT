<?php

require_once 'router.php';

$router = new Router();

$router->addRoute('task_1', function() {
    $taskPath = __DIR__ . '/task_1/index.php';
    if (file_exists($taskPath)) {
        include $taskPath;
    } else {
        echo "<h1>Задание 1 не найдено</h1>";
    }
});

$router->addRoute('task_2', function() {
    $taskPath = __DIR__ . '/task_2/index.php';
    if (file_exists($taskPath)) {
        include $taskPath;
    } else {
        echo "<h1>Задание 2 не найдено</h1>";
    }
});

$router->addRoute('task_3', function() {
    $taskPath = __DIR__ . '/task_3/index.php';
    if (file_exists($taskPath)) {
        include $taskPath;
    } else {
        echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 3</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .status { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107; }
        .back-link { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .back-link:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📝 Задание 3</h1>
        <div class='status'>
            <strong>⏳ В разработке</strong><br>
            Это задание пока не реализовано.
        </div>
        <a href='/' class='back-link'>← Вернуться на главную</a>
    </div>
</body>
</html>";
    }
});

$router->addRoute('task_4', function() {
    $taskPath = __DIR__ . '/task_4/index.php';
    if (file_exists($taskPath)) {
        include $taskPath;
    } else {
        echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 4</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .status { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107; }
        .back-link { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .back-link:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>📊 Задание 4</h1>
        <div class='status'>
            <strong>⏳ В разработке</strong><br>
            Это задание пока не реализовано.
        </div>
        <a href='/' class='back-link'>← Вернуться на главную</a>
    </div>
</body>
</html>";
    }
});

$router->addRoute('task_5', function() {
    $taskPath = __DIR__ . '/task_5/index.php';
    if (file_exists($taskPath)) {
        include $taskPath;
    } else {
        echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 5</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .status { background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107; }
        .back-link { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .back-link:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🏆 Задание 5</h1>
        <div class='status'>
            <strong>⏳ В разработке</strong><br>
            Это задание пока не реализовано.
        </div>
        <a href='/' class='back-link'>← Вернуться на главную</a>
    </div>
</body>
</html>";
    }
});

$router->handleRequest();
