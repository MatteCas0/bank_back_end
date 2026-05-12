<?php
use Slim\Factory\AppFactory;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/controllers/BankController.php';

$app = AppFactory::create();

$app->get('/{id}/movimenti', "BankController:movimenti");

$app->get('/{idA}/movimenti/{idM}', "BankController:transazione");

$app->get('/{id}/saldo', "BankController:saldo");

$app->get('/bank', "BankController:index");

$app->run();
