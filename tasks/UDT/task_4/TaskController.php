<?php

namespace App\Controllers;

use App\Services\DealService;

class TaskController
{
    private DealService $dealService;

    public function __construct(DealService $dealService)
    {
        $this->dealService = $dealService;
    }

    public function executeTask4(): void
    {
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
        h2 { color: #555; margin-top: 30px; }
        .status { background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #dc3545; }
        .filters { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .filter-group { margin: 10px 0; }
        .filter-group label { display: inline-block; width: 120px; font-weight: bold; }
        .filter-group select { padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 200px; }
        .filter-group button { padding: 8px 16px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px; }
        .filter-group button:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        .status-won { color: #28a745; font-weight: bold; }
        .status-lose { color: #dc3545; font-weight: bold; }
        .status-progress { color: #ffc107; font-weight: bold; }
        .amount { text-align: right; font-weight: bold; }
        .summary { background: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0; }
        .summary p { margin: 5px 0; font-size: 16px; }
        .back-link { display: inline-block; background: #6c757d; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .back-link:hover { background: #545b62; }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Задание 4: Фильтрация сделок</h1>";
            
            $deals = $this->dealService->loadDeals();
            $availableStatuses = $this->dealService->getAvailableStatuses($deals);
            
            echo "<div class='status'>";
            echo "Загружено сделок: <strong>" . $this->dealService->getDealsCount($deals) . "</strong>";
            echo "</div>\n";
            
            $this->displayFilters($availableStatuses);
            $this->displayDealsTable($deals);
            $this->displaySummary($deals);
            $this->displayJavaScript();
            
            echo "</div></body></html>";
            
        } catch (\Exception $e) {
            echo "<div class='error'>";
            echo "<h3>Ошибка выполнения:</h3>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "</div>";
        }
    }

    private function displayFilters(array $statuses): void
    {
        echo "<div class='filters'>";
        echo "<h2>Фильтры</h2>";
        echo "<div class='filter-group'>";
        echo "<label for='statusFilter'>Статус:</label>";
        echo "<select id='statusFilter'>";
        echo "<option value=''>Все статусы</option>";
        
        foreach ($statuses as $status) {
            $statusText = match($status) {
                'WON' => 'Выиграна',
                'LOSE' => 'Проиграна', 
                'IN_PROGRESS' => 'В процессе',
                default => $status
            };
            echo "<option value='{$status}'>{$statusText}</option>";
        }
        
        echo "</select>";
        echo "<button onclick='filterDeals()'>Применить фильтр</button>";
        echo "<button onclick='clearFilter()'>Сбросить</button>";
        echo "</div>";
        echo "</div>\n";
    }

    private function displayDealsTable(array $deals): void
    {
        echo "<h2>Сделки</h2>\n";
        echo "<table id='dealsTable'>";
        echo "<thead><tr><th>ID</th><th>Название</th><th>Статус</th><th>Сумма</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($deals as $deal) {
            $dealData = $deal->toArray();
            echo "<tr data-status='{$dealData['status']}'>";
            echo "<td>{$dealData['id']}</td>";
            echo "<td>" . htmlspecialchars($dealData['title']) . "</td>";
            echo "<td class='{$dealData['status_class']}'>{$dealData['status_text']}</td>";
            echo "<td class='amount'>" . number_format($dealData['amount'], 0, ',', ' ') . " ₽</td>";
            echo "</tr>";
        }
        
        echo "</tbody></table>\n";
    }

    private function displaySummary(array $deals): void
    {
        $totalAmount = $this->dealService->getTotalAmount($deals);
        $wonDeals = $this->dealService->getDealsByStatus($deals, 'WON');
        $loseDeals = $this->dealService->getDealsByStatus($deals, 'LOSE');
        
        echo "<div class='summary'>";
        echo "<h2>Сводка</h2>";
        echo "<p><strong>Всего сделок:</strong> " . count($deals) . "</p>";
        echo "<p><strong>Общая сумма:</strong> " . number_format($totalAmount, 0, ',', ' ') . " ₽</p>";
        echo "<p><strong>Выиграно сделок:</strong> " . count($wonDeals) . "</p>";
        echo "<p><strong>Проиграно сделок:</strong> " . count($loseDeals) . "</p>";
        echo "</div>\n";
    }

    private function displayJavaScript(): void
    {
        echo "<script>
function filterDeals() {
    const statusFilter = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('#dealsTable tbody tr');
    
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        
        if (statusFilter === '' || rowStatus === statusFilter) {
            row.classList.remove('hidden');
        } else {
            row.classList.add('hidden');
        }
    });
    
    updateSummary();
}

function clearFilter() {
    document.getElementById('statusFilter').value = '';
    filterDeals();
}

function updateSummary() {
    const visibleRows = document.querySelectorAll('#dealsTable tbody tr:not(.hidden)');
    let totalAmount = 0;
    let wonCount = 0;
    let loseCount = 0;
    
    visibleRows.forEach(row => {
        const status = row.getAttribute('data-status');
        const amountText = row.querySelector('.amount').textContent;
        const amount = parseFloat(amountText.replace(/[^0-9]/g, ''));
        
        totalAmount += amount;
        
        if (status === 'WON') wonCount++;
        if (status === 'LOSE') loseCount++;
    });
    
    const summaryDiv = document.querySelector('.summary');
    summaryDiv.innerHTML = `
        <h2>Сводка (отфильтровано)</h2>
        <p><strong>Показано сделок:</strong> \${visibleRows.length}</p>
        <p><strong>Общая сумма:</strong> \${totalAmount.toLocaleString('ru-RU')} ₽</p>
        <p><strong>Выиграно сделок:</strong> \${wonCount}</p>
        <p><strong>Проиграно сделок:</strong> \${loseCount}</p>
    `;
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Задание 4: Фильтрация сделок загружено');
});
</script>";
    }
}
