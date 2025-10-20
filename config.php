<?php

return [
    'database' => [
        'host' => 'localhost',
        'dbname' => 'test_udt',
        'username' => 'root',
        'password' => '123',
        'charset' => 'utf8mb4'
    ],
    'csv' => [
        'delimiter' => ';',
        'file_path' => __DIR__ . '/tasks/UDT/task_2/product.csv'
    ],
    'logging' => [
        'enabled' => true,
        'log_file' => __DIR__ . '/logs/app.log',
        'level' => 'INFO'
    ]
];
