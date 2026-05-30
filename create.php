<?php
// ─────────────────────────────────────────────
//  POST /api/products
//  Creates a new product
// ─────────────────────────────────────────────
require_once __DIR__ . '/../config/database.php';

$pdo  = getConnection();
$body = json_decode(file_get_contents('php://input'), true) ?? [];

// ── Validation ─────────────────────────────────
$errors = [];

if (empty($body['name']) || strlen(trim($body['name'])) < 2) {
    $errors['name'] = 'Name is required and must be at least 2 characters.';
}
if (!isset($body['price']) || !is_numeric($body['price']) || $body['price'] < 0) {
    $errors['price'] = 'Price must be a non-negative number.';
}
if (isset($body['stock']) && (!is_numeric($body['stock']) || $body['stock'] < 0)) {
    $errors['stock'] = 'Stock must be a non-negative integer.';
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Validation failed', 'errors' => $errors]);
    exit;
}

// ── Insert ─────────────────────────────────────
$stmt = $pdo->prepare(
    'INSERT INTO products (name, description, price, stock, category)
     VALUES (:name, :description, :price, :stock, :category)'
);
$stmt->execute([
    ':name'        => trim($body['name']),
    ':description' => trim($body['description'] ?? ''),
    ':price'       => (float) $body['price'],
    ':stock'       => (int)   ($body['stock'] ?? 0),
    ':category'    => trim($body['category'] ?? ''),
]);

$newId = (int) $pdo->lastInsertId();

// Return the newly created product
$fetch = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$fetch->execute([':id' => $newId]);
$product = $fetch->fetch();

http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Product created successfully.',
    'data'    => $product,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
