<?php

namespace App\Controllers;

use App\Services\DataService;

class TaskController
{
    private DataService $dataService;

    public function __construct(DataService $dataService)
    {
        $this->dataService = $dataService;
    }

    public function executeTask1(): void
    {
        try {
            echo "<h1>Задание 1: Анализ данных</h1>\n";
            
            $this->displayUsers();
            $this->displayWonOrLostDeals();
            
        } catch (\Exception $e) {
            echo "<div style='color: red;'>Ошибка: " . $e->getMessage() . "</div>\n";
        }
    }

    private function displayUsers(): void
    {
        echo "<h2>Все пользователи:</h2>\n";
        echo "<table border='1' cellpadding='5' cellspacing='0'>\n";
        echo "<tr><th>ID</th><th>Имя</th><th>Email</th></tr>\n";
        
        $users = $this->dataService->getAllUsers();
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($user->getId()) . "</td>";
            echo "<td>" . htmlspecialchars($user->getName()) . "</td>";
            echo "<td>" . htmlspecialchars($user->getEmail()) . "</td>";
            echo "</tr>\n";
        }
        
        echo "</table>\n";
        echo "<p><strong>Всего пользователей:</strong> " . count($users) . "</p>\n";
    }

    private function displayWonOrLostDeals(): void
    {
        echo "<h2>Сделки со статусом WON или LOSE:</h2>\n";
        echo "<table border='1' cellpadding='5' cellspacing='0'>\n";
        echo "<tr><th>ID</th><th>Название</th><th>Статус</th><th>Сумма</th></tr>\n";
        
        $deals = $this->dataService->getWonOrLostDeals();
        
        foreach ($deals as $deal) {
            $statusColor = $deal->getStatus() === 'WON' ? 'green' : 'red';
            echo "<tr>";
            echo "<td>" . htmlspecialchars($deal->getId()) . "</td>";
            echo "<td>" . htmlspecialchars($deal->getTitle()) . "</td>";
            echo "<td style='color: {$statusColor}; font-weight: bold;'>" . htmlspecialchars($deal->getStatus()) . "</td>";
            echo "<td>" . number_format($deal->getAmount(), 0, ',', ' ') . " ₽</td>";
            echo "</tr>\n";
        }
        
        echo "</table>\n";
        echo "<p><strong>Всего завершенных сделок:</strong> " . count($deals) . "</p>\n";
        
        $totalAmount = array_sum(array_map(fn($deal) => $deal->getAmount(), $deals));
        echo "<p><strong>Общая сумма завершенных сделок:</strong> " . number_format($totalAmount, 0, ',', ' ') . " ₽</p>\n";
    }
}
