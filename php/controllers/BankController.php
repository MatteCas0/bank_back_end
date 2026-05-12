<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class BankController
{
  public function index(Request $request, Response $response, $args){
    $mysqli_connection = new MySQLi('my_mariadb', 'root', 'ciccio', 'bank');
    $result = $mysqli_connection->query("SELECT * FROM accounts");
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $response->getBody()->write(json_encode($results));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function movimenti(Request $request, Response $response, $args){
    $id = $args['id'];
    
    $mysqli_connection = new MySQLi('my_mariadb', 'root', 'ciccio', 'bank');
    $stmt = $mysqli_connection->prepare("SELECT * FROM transactions t WHERE t.account_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $response->getBody()->write(json_encode($results));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function transazione(Request $request, Response $response, $args){
    $idA = $args['idA'];
    $idM = $args['idM'];

    $mysqli_connection = new MySQLi('my_mariadb', 'root', 'ciccio', 'bank');
    $stmt = $mysqli_connection->prepare("SELECT * FROM transactions t WHERE t.account_id = ? AND t.id = ?");
    $stmt->bind_param("ii", $idA, $idM);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $response->getBody()->write(json_encode($results));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function saldo(Request $request, Response $response, $args){
    $id = $args['id'];
    $deposits = 0;
    $withdrawals = 0;

    $mysqli_connection = new MySQLi('my_mariadb', 'root', 'ciccio', 'bank');
    $stmtD = $mysqli_connection->prepare("SELECT t.amount FROM transactions t WHERE t.account_id = ? AND t.type = 'deposit'");
    $stmtD->bind_param("i", $id);
    $stmtD->execute();
    $resultD = $stmtD->get_result();
    $resultsD = $resultD->fetch_all(MYSQLI_ASSOC);
    foreach ($resultsD as $key => $value) {
      $deposits += $value;
    }

    $stmtW = $mysqli_connection->prepare("SELECT t.amount FROM transactions t WHERE t.account_id = ? AND t.type = 'withdrawals'");
    $stmtW->bind_param("i", $id);
    $stmtW->execute();
    $resultW = $stmtW->get_result();
    $resultsW = $resultW->fetch_all(MYSQLI_ASSOC);
    foreach ($resultsW as $key => $value) {
      $withdrawals += $value;
    }

    $result = $deposits - $withdrawals;

    $response->getBody()->write(json_encode($result));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }
}
