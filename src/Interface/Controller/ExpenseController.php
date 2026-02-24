<?php

namespace App\Interface\Http\Controller;

use App\Application\UseCase\CreateExpenseUseCase;
use App\Infrastructure\Persistence\MysqlExpenseRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ExpenseController
{
    public function create(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        $useCase = new CreateExpenseUseCase(
            new MysqlExpenseRepository()
        );

        $useCase->execute($data);

        $response->getBody()->write(json_encode(['message' => 'Gasto criado']));
        return $response->withHeader('Content-Type', 'application/json');
    }
}