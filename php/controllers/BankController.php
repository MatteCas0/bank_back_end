<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class BankController
{
  private function getSaldo($id){
    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("SELECT SUM(t.amount) a, t.type FROM transactions t WHERE t.account_id = ? AND t.type = 'deposit' UNION SELECT SUM(tr.amount) am, tr.type FROM transactions tr WHERE tr.account_id = ? AND tr.type = 'withdrawal';");
    $stmt->bind_param("ii", $id, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);
    $saldo = $results[0]["a"] - $results[1]["a"];
    return (double)$saldo;
  }

  /*-----------------------------------------------  GET  ----------------------------------------------------*/

  public function accounts(Request $request, Response $response, $args){
    $mysqli_connection = Database::instance();
    $result = $mysqli_connection->query("SELECT * FROM accounts");
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $response->getBody()->write(json_encode($results));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function movimenti(Request $request, Response $response, $args){
    $id = $args['id'];
    
    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("SELECT * FROM transactions t WHERE t.account_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $response->getBody()->write(json_encode($results));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function movimenti_homepage(Request $request, Response $response, $args){
    $id = $args['id'];
    
    $mysqli_connection = Database::instance();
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

    $mysqli_connection = Database::instance();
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
    $saldo = $this->getSaldo($id);

    $response->getBody()->write(json_encode($saldo));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function account(Request $request, Response $response, $args){
    $id = $args['id'];

    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("SELECT * FROM accounts a WHERE a.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $response->getBody()->write(json_encode($results));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function fiat(Request $request, Response $response, $args){
    $id = $args['id'];
    $currencyB = $args['currency'];

    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("SELECT a.currency FROM accounts a WHERE a.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $results = $result->fetch_all(MYSQLI_ASSOC);

    $currencyA = $results[0]["currency"];


    $url = "https://api.frankfurter.dev/v2/rate/$currencyA/$currencyB";

    $curl = curl_init($url);
    
    curl_setopt_array($curl, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_TIMEOUT => 10,
    ]);

    $result = curl_exec($curl);
    
    if ($result === false) {
      die('Errore cURL: ' . curl_error($curl));
    }
    
    curl_close($curl);
    
    $data = json_decode($result, true);

    $rate = $data["rate"];

    $saldoFiat = $this->getSaldo($id) * $rate;

    $response->getBody()->write(json_encode($saldoFiat));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }


  /*-----------------------------------------------  POST  ----------------------------------------------------*/

  public function deposit(Request $request, Response $response, $args){
    $id = $args['id'];
    $params = $request->getBody()->getContents();
    $params = json_decode($params, true);
    $amount = $params["amount"];
    $description = $params["description"];

    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("INSERT INTO transactions(account_id, type, amount, description) VALUES(?, 'deposit', ?, ?)");
    $stmt->bind_param("iis", $id, $amount, $description);
    $stmt->execute();

    $result = $stmt->get_result();
    $response->getBody()->write(json_encode($result));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }
  
  public function withdrawal(Request $request, Response $response, $args){
    $id = $args['id'];
    $params = $request->getBody()->getContents();
    $params = json_decode($params, true);
    $amount = $params["amount"];
    $description = $params["description"];

    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("INSERT INTO transactions(account_id, type, amount, description) VALUES(?, 'withdrawal', ?, ?)");
    $stmt->bind_param("iis", $id, $amount, $description);
    $stmt->execute();

    $result = $stmt->get_result();
    $response->getBody()->write(json_encode($result));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }

  public function newAccount(Request $request, Response $response, $args){
    $params = $request->getBody()->getContents();
    $params = json_decode($params, true);
    $owner_name = $params["owner_name"];
    $currency = $params["currency"];

    $mysqli_connection = Database::instance();
    $stmt = $mysqli_connection->prepare("INSERT INTO accounts(owner_name, currency) VALUES(?, ?)");
    $stmt->bind_param("ss", $owner_name, $currency);
    $stmt->execute();

    $result = $stmt->get_result();
    $response->getBody()->write(json_encode($result));
    return $response->withHeader("Content-type", "application/json")->withStatus(200);
  }
}
