<?php
// ─────────────────────────────────────────────
//  GET /api/products          → all products
//  GET /api/products/{id}     → single product
//
//  Query params (list):
//    search, category, sort, order, page, limit
// ─────────────────────────────────────────────
require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id  = $_GET['id'] ?? null;

// ── Single product ─────────────────────────────
if ($id !== null) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => (int) $id]);
    $product = $stmt->fetch();

    if (!$product) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => "Product with id $id not found."]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Product retrieved successfully.',
        'data'    => $product,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// ── All products (with search / filter / sort / pagination) ───
$search   = $_GET['search']   ?? '';
$category = $_GET['category'] ?? '';
$sort     = in_array($_GET['sort'] ?? '', ['name', 'price', 'stock', 'created_at'])
                ? $_GET['sort'] : 'id';
$order    = strtoupper($_GET['order'] ?? 'ASC') === 'DESC' ? 'DESC' : 'ASC';
$page     = max(1, (int) ($_GET['page']  ?? 1));
$limit    = min(100, max(1, (int) ($_GET['limit'] ?? 10)));
$offset   = ($page - 1) * $limit;

$where  = [];
$params = [];

if ($search !== '') {
    $where[]           = '(name LIKE :search OR description LIKE :search2)';
    $params[':search']  = "%$search%";
    $params[':search2'] = "%$search%";
}
if ($category !== '') {
    $where[]             = 'category = :category';
    $params[':category'] = $category;
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products $whereSQL");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

// Paginated rows
$stmt = $pdo->prepare(
    "SELECT * FROM products $whereSQL ORDER BY $sort $order LIMIT :limit OFFSET :offset"
);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

echo json_encode([
    'success' => true,
    'message' => 'Products retrieved successfully.',
    'data'    => $products,
    'pagination' => [
        'total'        => $total,
        'per_page'     => $limit,
        'current_page' => $page,
        'last_page'    => (int) ceil($total / $limit),
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
