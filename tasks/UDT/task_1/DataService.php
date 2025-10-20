<?php

namespace App\Services;

use App\Models\User;
use App\Models\Deal;

class DataService
{
    private string $dataFilePath;

    public function __construct(string $dataFilePath)
    {
        $this->dataFilePath = $dataFilePath;
    }

    public function loadData(): array
    {
        if (!file_exists($this->dataFilePath)) {
            throw new \Exception("Файл данных не найден: {$this->dataFilePath}");
        }

        $jsonContent = file_get_contents($this->dataFilePath);
        $data = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception("Ошибка парсинга JSON: " . json_last_error_msg());
        }

        return $data;
    }

    public function getAllUsers(): array
    {
        $data = $this->loadData();
        $users = [];

        foreach ($data['users'] as $userData) {
            $users[] = User::fromArray($userData);
        }

        return $users;
    }

    public function getWonOrLostDeals(): array
    {
        $data = $this->loadData();
        $deals = [];

        foreach ($data['deals'] as $dealData) {
            $deal = Deal::fromArray($dealData);
            if ($deal->isWonOrLost()) {
                $deals[] = $deal;
            }
        }

        return $deals;
    }

    public function getAllDeals(): array
    {
        $data = $this->loadData();
        $deals = [];

        foreach ($data['deals'] as $dealData) {
            $deals[] = Deal::fromArray($dealData);
        }

        return $deals;
    }
}
