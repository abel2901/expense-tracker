<?php

namespace App\Domain\Repository;

use App\Domain\Entity\Expense;

interface ExpenseRepositoryInterface
{
    public function save(Expense $expense): void;
    public function findAll(): array;
    public function delete(int $id): void;
}