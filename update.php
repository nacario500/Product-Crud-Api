<?php
// ─────────────────────────────────────────────
//  PUT   /api/products/{id}   → full update
//  PATCH /api/products/{id}   → partial update
// ─────────────────────────────────────────────
require_once __DIR__ . '/../config/database.php';

$pdo     = getConnection();
$method  = $_SERVER['REQUEST_METHOD'];
$partial = ($method === 'PATCH');
$id      = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Product id is required.']);
    exit;
}

// ── Check product exists ───────────────────────
$check = $pdo->prepare('SELECT id FROM products WHERE id = :id');
$check->execute([':id' => (int) $id]);
if (!$check->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => "Product with id $id not found."]);
    exit;
}

$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$errors = [];

// ── Validation ─────────────────────────────────
if (!$partial || array_key_exists('name', $body)) {
    if (empty($body['name']) || strlen(trim($body['name'])) < 2)
        $errors['name'] = 'Name is required and must be at least 2 characters.';
}
if (!$partial || array_key_exists('price', $body)) {
    if (!isset($body['price']) || !is_numeric($body['price']) || $body['price'] < 0)
        $errors['price'] = 'Price must be a non-negative number.';
}
if (array_key_exists('stock', $body) && (!is_numeric($body['stock']) || $body['stock'] < 0)) {
    $errors['stock'] = 'Stock must be a non-negative integer.';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Validation failed', 'errors' => $errors]);
    exit;
}

// ── Build SET clause dynamically ───────────────
$allowed = ['name', 'description', 'price', 'stock', 'category'];
$sets    = [];
$params  = [':id' => (int) $id];

foreach ($allowed as $field) {
    if (array_key_exists($field, $body)) {
        $sets[]            = "$field = :$field";
        $params[":$field"] = match ($field) {
            'price' => (float) $body[$field],
            'stock' => (int)   $body[$field],
            default => trim($body[$field]),
        };
    }
}

if (empty($sets)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No valid fields provided for update.']);
    exit;
}

$pdo->prepare("UPDATE products SET " . implode(', ', $sets) . " WHERE id = :id")
    ->execute($params);

// Return updated product
$fetch = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$fetch->execute([':id' => (int) $id]);
$product = $fetch->fetch();

echo json_encode([
    'success' => true,
    'message' => 'Product updated successfully.',
    'data'    => $product,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
