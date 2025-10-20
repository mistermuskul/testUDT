<?php

namespace App\Services;

use App\Models\Deal;

class DealService
{
    private string $jsonFile;

    public function __construct(string $jsonFile)
    {
        $this->jsonFile = $jsonFile;
    }

    public function loadDeals(): array
    {
        if (!file_exists($this->jsonFile)) {
            throw new \Exception("JSON файл не найден: " . $this->jsonFile);
        }

        $jsonContent = file_get_contents($this->jsonFile);
        if ($jsonContent === false) {
            throw new \Exception("Ошибка чтения JSON файла");
        }

        $data = json_decode($jsonContent, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Ошибка парсинга JSON: " . json_last_error_msg());
        }

        $deals = [];
        foreach ($data as $dealData) {
            if (!isset($dealData['id'], $dealData['title'], $dealData['status'], $dealData['amount'])) {
                continue;
            }

            $deals[] = new Deal(
                (int)$dealData['id'],
                $dealData['title'],
                $dealData['status'],
                (float)$dealData['amount']
            );
        }

        return $deals;
    }

    public function getDealsByStatus(array $deals, string $status): array
    {
        return array_filter($deals, function(Deal $deal) use ($status) {
            return $deal->getStatus() === $status;
        });
    }

    public function getAvailableStatuses(array $deals): array
    {
        $statuses = [];
        foreach ($deals as $deal) {
            $status = $deal->getStatus();
            if (!in_array($status, $statuses)) {
                $statuses[] = $status;
            }
        }
        return $statuses;
    }

    public function getTotalAmount(array $deals): float
    {
        return array_sum(array_map(function(Deal $deal) {
            return $deal->getAmount();
        }, $deals));
    }

    public function getDealsCount(array $deals): int
    {
        return count($deals);
    }
}
