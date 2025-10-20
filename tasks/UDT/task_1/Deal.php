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

    public function isWonOrLost(): bool
    {
        return in_array($this->status, ['WON', 'LOSE']);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status,
            'amount' => $this->amount
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['ID'],
            $data['TITLE'],
            $data['STATUS'],
            $data['AMOUNT']
        );
    }
}
