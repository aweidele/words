<?php
header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json; charset=utf-8');
$method = $_SERVER["REQUEST_METHOD"];

$limit = 100;
$orderby = "word";
$where = [];

if($method === "GET") {

  if( isset($_REQUEST['startswith']) && $_REQUEST['startswith'] ) {
    $where[] = "LEFT(word, 1) = '" . $_REQUEST['startswith'] . "'";
  }

  if( isset($_REQUEST['min']) && isset($_REQUEST['max']) ) {
    $where[] = "CHAR_LENGTH(word) BETWEEN " . $_REQUEST['min'] . " AND " . $_REQUEST['max'];
  }
  else if( isset($_REQUEST['min']) ) {
    $where[] = "CHAR_LENGTH(word) >= " . $_REQUEST['min'];
  }
  else if( isset($_REQUEST['max']) ) {
    $where[] = "CHAR_LENGTH(word) <= " . $_REQUEST['max'];
  }

  if( isset($_REQUEST['numwords']) ) {
    $limit = $_REQUEST['numwords'];
  }

  if( isset($_REQUEST['order']) && $_REQUEST['order'] === "random" ) {
    $orderby = "rand()";
  }
}

$sql = "SELECT * FROM words";
$sql .= sizeof($where) ? " WHERE " . implode( " AND ", $where) : '';
$sql .= " ORDER BY " . $orderby . " LIMIT " . $limit;

$user = "lamp";
$pass = "lamp";

$connection = mysqli_connect("database", "lamp", "lamp") or die ("Couldn't connect to server.");
$db = mysqli_select_db($connection,"lamp") or die ("Couldn't select database");
$sql_result = mysqli_query($connection, $sql) or die (json_encode(["msg" => "Couldn't execute query", "sql" => $sql]));
$results = mysqli_fetch_all($sql_result, MYSQLI_ASSOC);

$result = [
  "method" => $method,
  "sql" => $sql,
  "params" => $_REQUEST,
  "words" => $results
];
echo json_encode($result);

$sth = null;
$dbh = null;