<?php
require "../vendor/autoload.php";

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__FILE__, 2));
$dotenv->load();
use \app\database\Connection;
use Firebase\JWT\JWT;

$connection = Connection::connect();
$v = "GABRIEL SOUZA";

$id_user = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$name_user = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
// $name_user = "GABRIEL SOUZA";
$stmt = $connection->prepare("SELECT * FROM acessadm WHERE name_user = :user");
$stmt->bindParam(':user', $name_user);
$stmt->execute();

$user_stmt = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user_stmt) {
    http_response_code(401);
    echo json_encode(['message' => 'Usuário não encontrado']);
    exit;
}

if ($user_stmt['id'] == $id_user) {
    $payload = [
        "exp" => time() + 10,
        "iat" => time(),
        "user" => $user_stmt['name_user']
    ];

    $encoded = JWT::encode($payload, $_ENV['KEY'], 'HS256');

    echo json_encode(['acessToken' => "{$encoded}"]);
}

