<?php
// ─────────────────────────────────────────────
//  DELETE /api/products/{id}
//  Permanently removes a product
// ─────────────────────────────────────────────
require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id  = $_GET['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Product id is required.']);
    exit;
}

$stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
$stmt->execute([':id' => (int) $id]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => "Product with id $id not found."]);
    exit;
}

http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => "Product with id $id deleted successfully.",
], JSON_PRETTY_PRINT);
