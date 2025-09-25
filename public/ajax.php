<?php
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Cart.php';
header('Content-Type: application/json; charset=utf-8');
// Ensure JSON requests

$action = $_GET['action'] ?? null;
$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($action === null && isset($input['action'])) $action = $input['action'];

// unauthenticated endpoints: stats can be open, but adding to cart requires auth
if ($action === 'count_stats') {
  require_once __DIR__ . '/../src/config.php';
  $totUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
  $totProducts = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
  $totSuppliers = $pdo->query('SELECT COUNT(*) FROM suppliers')->fetchColumn();
  echo json_encode(['users'=>$totUsers,'products'=>$totProducts,'suppliers'=>$totSuppliers]); exit;
}

if (!Auth::check()) { http_response_code(401); echo json_encode(['error'=>'not authenticated']); exit; }

$cart = new Cart($pdo);
$user_id = Auth::userId();

if ($action === 'add_to_cart') {
  $ids = $input['product_ids'] ?? [];
  if (!is_array($ids) || count($ids)===0) { echo json_encode(['error'=>'no products']); exit; }
  $cart_id = $cart->getOpenCartId($user_id);
  $cart->addProducts($cart_id, $ids);
  echo json_encode(['success'=>true]); exit;
}

echo json_encode(['error'=>'invalid action']);
