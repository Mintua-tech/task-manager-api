<?php
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../controllers/TaskController.php';

$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$controller = new TaskController($pdo);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode('/', trim($uri, '/'));

if ($uri[0] !== 'tasks') {
    http_response_code(404);
    echo json_encode(["error" => "Not found"]);
    exit;
}

$id = $uri[1] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

$controller->handleRequest($method, $id);
