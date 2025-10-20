<?php
echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Задание 5 - Laravel CRUD</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #007bff; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .code-block { background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #6c757d; font-family: monospace; font-size: 14px; overflow-x: auto; }
        .file-info { background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #17a2b8; }
        .back-link { display: inline-block; background: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .back-link:hover { background: #545b62; }
        .endpoint { background: #fff3cd; padding: 10px; border-radius: 4px; margin: 5px 0; border-left: 3px solid #ffc107; }
        .method { font-weight: bold; padding: 2px 6px; border-radius: 3px; color: white; }
        .get { background: #28a745; }
        .post { background: #007bff; }
        .put { background: #ffc107; color: #000; }
        .delete { background: #dc3545; }
    </style>
</head>
<body>
    <div class='container'>
        <a href='/' class='back-link'>← Вернуться на главную</a>
        <h1>Задание 5: Laravel CRUD для товаров</h1>
        
        <div class='status'>
            <strong>Задание выполнено!</strong><br>
            Созданы все необходимые файлы для Laravel приложения с CRUD операциями для товаров.
        </div>

        <h2>Созданные файлы</h2>
        
        <div class='file-info'>
            <h3>1. Модель Product (app/Models/Product.php)</h3>
            <p>Eloquent модель с:</p>
            <ul>
                <li>Mass assignment protection</li>
                <li>Type casting для price и quantity</li>
                <li>Scopes для фильтрации (byName, byArt, byPriceRange)</li>
                <li>Accessors для форматирования данных</li>
            </ul>
        </div>

        <div class='file-info'>
            <h3>2. Контроллер ProductController (app/Http/Controllers/ProductController.php)</h3>
            <p>RESTful контроллер с методами:</p>
            <ul>
                <li><strong>index()</strong> - получение списка товаров с фильтрацией и пагинацией</li>
                <li><strong>store()</strong> - создание нового товара с валидацией</li>
                <li><strong>show()</strong> - получение конкретного товара</li>
                <li><strong>update()</strong> - обновление товара с валидацией</li>
                <li><strong>destroy()</strong> - удаление товара</li>
            </ul>
        </div>

        <div class='file-info'>
            <h3>3. Маршруты (routes/web.php)</h3>
            <p>Явно указанные HTTP методы согласно заданию:</p>
        </div>

        <h2>API Endpoints</h2>
        
        <div class='endpoint'>
            <span class='method get'>GET</span> <strong>/products</strong> - Получить список товаров
            <br><small>Параметры: name, art, min_price, max_price, sort_by, sort_order, per_page</small>
        </div>
        
        <div class='endpoint'>
            <span class='method post'>POST</span> <strong>/products</strong> - Создать новый товар
            <br><small>Тело: {name, art, price, quantity}</small>
        </div>
        
        <div class='endpoint'>
            <span class='method get'>GET</span> <strong>/products/{id}</strong> - Получить товар по ID
        </div>
        
        <div class='endpoint'>
            <span class='method put'>PUT</span> <strong>/products/{id}</strong> - Обновить товар
            <br><small>Тело: {name?, art?, price?, quantity?}</small>
        </div>
        
        <div class='endpoint'>
            <span class='method delete'>DELETE</span> <strong>/products/{id}</strong> - Удалить товар
        </div>

        <h2>Примеры использования</h2>
        
        <div class='code-block'>
<strong>Получение всех товаров:</strong>
GET /products

<strong>Фильтрация по названию:</strong>
GET /products?name=телефон

<strong>Создание товара:</strong>
POST /products
Content-Type: application/json
{
    \"name\": \"iPhone 15\",
    \"art\": \"IPH15-128\",
    \"price\": 79990.00,
    \"quantity\": 10
}

<strong>Обновление товара:</strong>
PUT /products/1
Content-Type: application/json
{
    \"price\": 74990.00,
    \"quantity\": 5
}

<strong>Удаление товара:</strong>
DELETE /products/1
        </div>

        <div class='status'>
            <strong>Особенности реализации:</strong><br>
            • Полная валидация данных с кастомными сообщениями<br>
            • Обработка ошибок с соответствующими HTTP статусами<br>
            • Поддержка фильтрации и сортировки<br>
            • Пагинация результатов<br>
            • Уникальность артикула<br>
            • Type casting для числовых полей
        </div>
    </div>
</body>
</html>";
?>
