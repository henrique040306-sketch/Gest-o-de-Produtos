<?php
require_once __DIR__ . '/config.php';
class Product {
  private $pdo;
  public function __construct($pdo){ $this->pdo = $pdo; }

  public function create($name,$price,$supplier_id,$sku=null,$description=null){
    $stmt = $this->pdo->prepare('INSERT INTO products (name,price,supplier_id,sku,description) VALUES (?,?,?,?,?)');
    return $stmt->execute([$name,$price,$supplier_id,$sku,$description]);
  }

  public function update($id,$name,$price,$supplier_id,$sku,$description){
    $stmt = $this->pdo->prepare('UPDATE products SET name=?,price=?,supplier_id=?,sku=?,description=? WHERE id=?');
    return $stmt->execute([$name,$price,$supplier_id,$sku,$description,$id]);
  }

  public function delete($id){
    $stmt = $this->pdo->prepare('DELETE FROM products WHERE id=?');
    return $stmt->execute([$id]);
  }

  public function find($id){
    $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id=?');
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  public function all(){
    $stmt = $this->pdo->query('SELECT p.*, s.name AS supplier_name FROM products p LEFT JOIN suppliers s ON p.supplier_id = s.id ORDER BY p.id DESC');
    return $stmt->fetchAll();
  }
}
