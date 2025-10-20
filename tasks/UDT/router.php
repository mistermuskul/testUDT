<?php

class Router
{
    private array $routes = [];
    private string $basePath;

    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function addRoute(string $path, callable $handler): void
    {
        $this->routes[$path] = $handler;
    }

    public function handleRequest(): void
    {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($requestUri, PHP_URL_PATH);
        $path = str_replace($this->basePath, '', $path);
        $path = trim($path, '/');

        if (empty($path)) {
            $this->showHomePage();
            return;
        }

        if (isset($this->routes[$path])) {
            $this->routes[$path]();
        } else {
            $this->show404();
        }
    }

    private function showHomePage(): void
    {
        echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>UDT Test Tasks</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .task-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .task-card { background: #f8f9fa; padding: 20px; border-radius: 8px; border-left: 4px solid #007bff; transition: transform 0.2s; }
        .task-card:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .task-card h3 { margin: 0 0 10px 0; color: #333; }
        .task-card p { margin: 0 0 15px 0; color: #666; font-size: 14px; }
        .task-link { display: inline-block; background: #007bff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .task-link:hover { background: #0056b3; }
        .status { display: inline-block; padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .status.completed { background: #d4edda; color: #155724; }
        .status.in-progress { background: #fff3cd; color: #856404; }
        .status.pending { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🚀 UDT Test Tasks</h1>
        <div class='task-grid'>";

        $tasks = [
            [
                'title' => 'Задание 1',
                'description' => 'Чтение JSON и вывод пользователей/сделок',
                'status' => 'completed',
                'url' => '/task_1'
            ],
            [
                'title' => 'Задание 2', 
                'description' => 'Импорт товаров из CSV в БД',
                'status' => 'completed',
                'url' => '/task_2'
            ],
            [
                'title' => 'Задание 3',
                'description' => 'PHP код (пока не реализовано)',
                'status' => 'pending',
                'url' => '/task_3'
            ],
            [
                'title' => 'Задание 4',
                'description' => 'JSON данные (пока не реализовано)',
                'status' => 'pending', 
                'url' => '/task_4'
            ],
            [
                'title' => 'Задание 5',
                'description' => 'Финальное задание (пока не реализовано)',
                'status' => 'pending',
                'url' => '/task_5'
            ]
        ];

        foreach ($tasks as $task) {
            $statusText = match($task['status']) {
                'completed' => 'Готово',
                'in-progress' => 'В работе',
                'pending' => 'Ожидает'
            };

            echo "<div class='task-card'>";
            echo "<h3>{$task['title']}</h3>";
            echo "<p>{$task['description']}</p>";
            echo "<span class='status {$task['status']}'>{$statusText}</span><br><br>";
            
            if ($task['status'] === 'completed') {
                echo "<a href='{$task['url']}' class='task-link'>Запустить</a>";
            } else {
                echo "<span class='task-link' style='background: #6c757d; cursor: not-allowed;'>Скоро</span>";
            }
            
            echo "</div>";
        }

        echo "</div>
        <div style='margin-top: 30px; text-align: center; color: #666; font-size: 14px;'>
            <p>Выберите задание для выполнения</p>
        </div>
    </div>
</body>
</html>";
    }

    private function show404(): void
    {
        http_response_code(404);
        echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>404 - Страница не найдена</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #f5f5f5; text-align: center; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        h1 { color: #dc3545; font-size: 72px; margin: 0; }
        h2 { color: #333; margin: 20px 0; }
        p { color: #666; margin: 20px 0; }
        .back-link { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .back-link:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>404</h1>
        <h2>Страница не найдена</h2>
        <p>Запрашиваемая страница не существует.</p>
        <a href='/' class='back-link'>← Вернуться на главную</a>
    </div>
</body>
</html>";
    }
}
