<?php
require_once __DIR__ . '/config.php';
class Cart {
  private $pdo;
  public function __construct($pdo){ $this->pdo = $pdo; }

  public function getOpenCartId($user_id){
    $stmt = $this->pdo->prepare('SELECT id FROM carts WHERE user_id = ? AND status = "open" LIMIT 1');
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    if ($row) return $row['id'];
    $stmt = $this->pdo->prepare('INSERT INTO carts (user_id,status) VALUES (?,"open")');
    $stmt->execute([$user_id]);
    return $this->pdo->lastInsertId();
  }

  public function addProducts($cart_id, $product_ids = []){
    $stmt = $this->pdo->prepare('INSERT IGNORE INTO cart_items (cart_id,product_id) VALUES (?,?)');
    foreach($product_ids as $pid){
      $stmt->execute([$cart_id,$pid]);
    }
    return true;
  }

  public function itemsForUser($user_id){
    $stmt = $this->pdo->prepare('SELECT p.* FROM cart_items ci JOIN carts c ON ci.cart_id = c.id JOIN products p ON ci.product_id = p.id WHERE c.user_id = ? AND c.status = "open"');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
  }

  public function summary($user_id){
    $stmt = $this->pdo->prepare('SELECT COUNT(ci.id) AS total_items, IFNULL(SUM(p.price),0) AS total_price FROM cart_items ci JOIN carts c ON ci.cart_id = c.id JOIN products p ON ci.product_id = p.id WHERE c.user_id = ? AND c.status = "open"');
    $stmt->execute([$user_id]);
    return $stmt->fetch();
  }

  public function removeItem($user_id, $product_id){
    // find open cart id
    $stmt = $this->pdo->prepare('SELECT c.id AS cart_id FROM carts c WHERE c.user_id = ? AND c.status = "open" LIMIT 1');
    $stmt->execute([$user_id]);
    $c = $stmt->fetch();
    if (!$c) return false;
    $stmt = $this->pdo->prepare('DELETE ci FROM cart_items ci WHERE ci.cart_id = ? AND ci.product_id = ?');
    return $stmt->execute([$c['cart_id'],$product_id]);
  }

  public function emptyCart($user_id){
    $stmt = $this->pdo->prepare('SELECT id FROM carts WHERE user_id = ? AND status = "open" LIMIT 1');
    $stmt->execute([$user_id]);
    $c = $stmt->fetch();
    if (!$c) return false;
    $stmt = $this->pdo->prepare('DELETE FROM cart_items WHERE cart_id = ?');
    return $stmt->execute([$c['id']]);
  }
}
