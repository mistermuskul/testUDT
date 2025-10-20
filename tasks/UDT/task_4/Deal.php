<?php

namespace App\Models;

class Deal
{
    private int $id;
    private string $title;
    private string $status;
    private float $amount;

    public function __construct(int $id, string $title, string $status, float $amount)
    {
        $this->id = $id;
        $this->title = $title;
        $this->status = $status;
        $this->amount = $amount;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getStatusText(): string
    {
        return match($this->status) {
            'WON' => 'Выиграна',
            'LOSE' => 'Проиграна',
            'IN_PROGRESS' => 'В процессе',
            default => $this->status
        };
    }

    public function getStatusClass(): string
    {
        return match($this->status) {
            'WON' => 'status-won',
            'LOSE' => 'status-lose',
            'IN_PROGRESS' => 'status-progress',
            default => 'status-unknown'
        };
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status,
            'amount' => $this->amount,
            'status_text' => $this->getStatusText(),
            'status_class' => $this->getStatusClass()
        ];
    }
}
