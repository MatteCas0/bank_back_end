<?php
use Slim\Factory\AppFactory;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/Database.php';
require __DIR__ . '/controllers/BankController.php';

$app = AppFactory::create();

$app->get('/accounts/{id}/movimenti/', "BankController:movimenti");
$app->get('/accounts/{id}/movimenti', "BankController:movimenti");

$app->get('/accounts/{id}/movimenti_homepage/', "BankController:movimenti_homepage");
$app->get('/accounts/{id}/movimenti_homepage', "BankController:movimenti_homepage");


$app->get('/accounts/{idA}/movimenti/{idM}/', "BankController:transazione");
$app->get('/accounts/{idA}/movimenti/{idM}', "BankController:transazione");


$app->get('/accounts/{id}/saldo/', "BankController:saldo");
$app->get('/accounts/{id}/saldo', "BankController:saldo");


$app->get('/accounts/{id}/', "BankController:account");
$app->get('/accounts/{id}', "BankController:account");


$app->get('/accounts/{id}/saldo/fiat/{currency}/', "BankController:fiat");
$app->get('/accounts/{id}/saldo/fiat/{currency}', "BankController:fiat");

$app->get('/accounts/{id}/saldo/crypto/', "BankController:crypto");
$app->get('/accounts/{id}/saldo/crypto', "BankController:crypto");

$app->get('/accounts/', "BankController:accounts");
$app->get('/accounts', "BankController:accounts");


$app->post('/accounts/{id}/deposit', "BankController:deposit");

$app->post('/accounts/{id}/withdrawal', "BankController:withdrawal");

$app->post('/accounts/new', "BankController:newAccount");


$app->run();
