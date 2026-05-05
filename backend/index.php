<?php
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'db.php';
require_once 'tasks.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip leading /api prefix if present
$uri = preg_replace('#^/api#', '', $uri);

// Route: /tasks or /tasks/{id}
if (preg_match('#^/tasks(/(\d+))?$#', $uri, $matches)) {
    $id = $matches[2] ?? null;
    $handler = new TaskHandler($pdo);

    switch ($method) {
        case 'GET':
            echo json_encode($handler->getAll());
            break;
        case 'POST':
            $body = json_decode(file_get_contents('php://input'), true);
            echo json_encode($handler->create($body));
            break;
        case 'PUT':
            $body = json_decode(file_get_contents('php://input'), true);
            echo json_encode($handler->update($id, $body));
            break;
        case 'DELETE':
            echo json_encode($handler->delete($id));
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}
