<?php
namespace App\Domain\Entity;

class Category
{
    private ?int $id;
    private string $category;

    public function __construct(
        ?int $id,
        string $description
    ) {
        $this->id = $id;
        $this->category = $category;
    }

    public function getId(): ?int { return $this->id; }
    public function getCategory(): string { return $this->category; }
}