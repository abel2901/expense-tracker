<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Expense;
use App\Domain\Repository\ExpenseRepositoryInterface;
use App\Infrastructure\Database\Connection;
use PDO;

class MysqlExpenseRepository implements ExpenseRepositoryInterface
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Connection::getConnection();
    }

    public function save(Expense $expense): void
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO expenses (description, amount, date, category)
             VALUES (:description, :amount, :date, :category)"
        );

        $stmt->execute([
            'description' => $expense->getDescription(),
            'amount' => $expense->getAmount(),
            'date' => $expense->getDate()->format('Y-m-d'),
            'category' => $expense->getCategory()
        ]);
    }

    public function findAll(): array
    {
        return $this->conn->query("SELECT * FROM expenses")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id): void
    {
        $stmt = $this->conn->prepare("DELETE FROM expenses WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}