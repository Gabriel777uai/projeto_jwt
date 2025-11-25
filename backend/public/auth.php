<?php
require "../vendor/autoload.php";

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization, x-xsrf-token, X-Requested-With, cache-control, x_xsrf-token');
header('Content-Type: application/json');

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__FILE__, 2));
$dotenv->load();
use Firebase\JWT\JWT;
$autorization = $_SERVER['HTTP_AUTHORIZATION'];
// $autorization = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE3NjQwOTgyODAsImlhdCI6MTc2NDA5NDY4MCwidXNlciI6IkdBQlJJRUwgU09VWkEifQ.GecgoOTz9aH3AoQpQWkDSkBY8Jk26kAlIjsfUuHYbCQ";
// $token = $autorization;
$token = str_replace('Bearer ', '', $autorization);

try {
    $decoded = JWT::decode($token, new \Firebase\JWT\Key($_SERVER['KEY'], 'HS256'));
    echo json_encode($decoded);
} catch (Exception $e) {
    echo json_encode(['message' => $e->getMessage()]);
    exit;
}
