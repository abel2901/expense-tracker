<?php

require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/../src/Database/Connection.php'; 
use Slim\Factory\AppFactory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

$app = AppFactory::create();
$app->addBodyParsingMiddleware();

// Rota raiz (IMPORTANTE para não dar NotFound)

// Middleware de CORS
$app->add(function (Request $request, $handler) {
    if ($request->getMethod() === 'OPTIONS') {
        $response = new \Slim\Psr7\Response();
    } else {
        $response = $handler->handle($request);
    }

    return $response
        ->withHeader('Access-Control-Allow-Origin', '*')
        ->withHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With')
        ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->withHeader('Access-Control-Allow-Credentials', 'true');
});

// Necessário para requisições OPTIONS (preflight)
$app->options('/{routes:.+}', function (Request $request, Response $response) {
    return $response;
});

$app->get('/', function ($request, $response) {
    $response->getBody()->write("API Expense Tracker rodando 🚀");
    return $response;
});

// Rota de teste de gastos
$app->get('/expenses', function ($request, $response) use ($pdo) {

    $stmt = $pdo->query("
    SELECT 
        e.id, e.description, e.amount, e.date, e.categoryId, c.Category as categoryName
        FROM expenses e LEFT JOIN categories c ON e.categoryId = c.Id");
    $expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode($expenses));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->post('/expenses', function ($request, $response) use ($pdo) {
    $data = $request->getParsedBody();

    $sql = "INSERT INTO expenses (description, amount, date, categoryId)
            VALUES (:description, :amount, :date, :categoryId)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':description' => $data['description'],
        ':amount' => $data['amount'],
        ':date' => $data['date'],
        ':categoryId' => $data['categoryId']
    ]);

    $response->getBody()->write(json_encode(["message" => "Gasto criado"]));
    return $response->withHeader('Content-Type', 'application/json');
});

//obtem todas as categorias
$app->get('/categories', function ($request, $response) use ($pdo) {
    $stmt = $pdo->query("SELECT Id, Category FROM categories");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode($categories));
    return $response->withHeader('Content-Type', 'application/json');
});

// Deletar gasto
$app->delete('/expenses/{id}', function ($request, $response, $args) use ($pdo) {
    $id = $args['id'];

    $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = :id");
    $stmt->execute([':id' => $id]);

    $response->getBody()->write(json_encode(["message" => "Gasto deletado"]));
    return $response->withHeader('Content-Type', 'application/json');
});

// Atualizar gasto
$app->put('/expenses/{id}', function ($request, $response, $args) use ($pdo) {
    $id = $args['id'];
    $data = $request->getParsedBody();

    $sql = "UPDATE expenses 
            SET description = :description,
                amount = :amount,
                date = :date,
                categoryId = :categoryId
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':description' => $data['description'],
        ':amount' => $data['amount'],
        ':date' => $data['date'],
        ':categoryId' => $data['categoryId'],
        ':id' => $id
    ]);

    $response->getBody()->write(json_encode(["message" => "Gasto atualizado"]));
    return $response->withHeader('Content-Type', 'application/json');
});

$app->get('/incomes', function ($request, $response) use ($pdo) {

    $stmt = $pdo->query("
    SELECT 
        i.id, i.description, i.amount, i.date, i.categoryIncomeId, c.categoryIncome as categoryName
        FROM Incomes i LEFT JOIN IncomeCategory c ON i.categoryIncomeId = c.id");
    $incomes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response->getBody()->write(json_encode($incomes));
    return $response->withHeader('Content-Type', 'application/json');
});
$app->run();