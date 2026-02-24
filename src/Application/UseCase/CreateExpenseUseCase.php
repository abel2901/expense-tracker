<?php

namespace App\Application\UseCase;

use App\Domain\Entity\Expense;
use App\Domain\Repository\ExpenseRepositoryInterface;

class CreateExpenseUseCase
{
    private ExpenseRepositoryInterface $repository;

    public function __construct(ExpenseRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(array $data): void
    {
        $expense = new Expense(
            null,
            $data['description'],
            (float)$data['amount'],
            new \DateTime($data['date']),
            $data['category']
        );

        $this->repository->save($expense);
    }
}