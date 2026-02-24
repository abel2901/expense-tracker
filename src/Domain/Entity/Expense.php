<?php

namespace App\Domain\Entity;

class Expense
{
    private ?int $id;
    private string $description;
    private float $amount;
    private \DateTime $date;
    private int $category;

    public function __construct(
        ?int $id,
        string $description,
        float $amount,
        DateTime $date,
        int $category
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->amount = $amount;
        $this->date = $date;
        $this->category = $category;
    }

    public function getId(): ?int { return $this->id; }
    public function getDescription(): string { return $this->description; }
    public function getAmount(): float { return $this->amount; }
    public function getDate(): \DateTime { return $this->date; }
    public function getCategory(): int { return $this->category; }
}