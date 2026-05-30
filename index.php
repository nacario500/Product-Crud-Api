<?php
// ─────────────────────────────────────────────
//  REST API Router
//  Dispatches requests to the correct endpoint
//
//  Routes:
//   GET    /api/products          → read.php (all)
//   GET    /api/products/{id}     → read.php (one)
//   POST   /api/products          → create.php
//   PUT    /api/products/{id}     → update.php
//   PATCH  /api/products/{id}     → update.php
//   DELETE /api/products/{id}     → delete.php
// ─────────────────────────────────────────────

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/');

// Match /api/products  or  /api/products/{id}
if (!preg_match('#/api/products(?:/(\d+))?$#', $uri, $matches)) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Endpoint not found. Use /api/products']);
    exit;
}

// If an id is in the URL, pass it via $_GET so endpoint files can read it
if (!empty($matches[1])) {
    $_GET['id'] = $matches[1];
}

// Dispatch to the correct endpoint file
switch ($method) {
    case 'GET':
        require __DIR__ . '/endpoints/read.php';
        break;

    case 'POST':
        require __DIR__ . '/endpoints/create.php';
        break;

    case 'PUT':
    case 'PATCH':
        if (empty($_GET['id'])) {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Product id is required in the URL.']);
            exit;
        }
        require __DIR__ . '/endpoints/update.php';
        break;

    case 'DELETE':
        if (empty($_GET['id'])) {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Product id is required in the URL.']);
            exit;
        }
        require __DIR__ . '/endpoints/delete.php';
        break;

    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
}
