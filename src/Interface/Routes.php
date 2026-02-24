<?php

use Slim\App;
use App\Interface\Http\Controller\ExpenseController;

return function (App $app) {
    $controller = new ExpenseController();
    $categoryController = new CategoryController(); // nova linha

    $app->post('/expenses', [$controller, 'create']);

    $app->get('/categories', [$categoryController, 'list']);
};