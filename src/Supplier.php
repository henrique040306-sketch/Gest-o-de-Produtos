<?php
require_once __DIR__ . '/config.php';
class Supplier {
  private $pdo;
  public function __construct($pdo){ $this->pdo = $pdo; }

  public function create($name,$document=null,$phone=null,$email=null){
    $stmt = $this->pdo->prepare('INSERT INTO suppliers (name,document,phone,email) VALUES (?,?,?,?)');
    return $stmt->execute([$name,$document,$phone,$email]);
  }

  public function update($id,$name,$document,$phone,$email){
    $stmt = $this->pdo->prepare('UPDATE suppliers SET name=?,document=?,phone=?,email=? WHERE id=?');
    return $stmt->execute([$name,$document,$phone,$email,$id]);
  }

  public function delete($id){
    $stmt = $this->pdo->prepare('DELETE FROM suppliers WHERE id=?');
    return $stmt->execute([$id]);
  }

  public function find($id){
    $stmt = $this->pdo->prepare('SELECT * FROM suppliers WHERE id=?');
    $stmt->execute([$id]);
    return $stmt->fetch();
  }

  public function all(){
    $stmt = $this->pdo->query('SELECT * FROM suppliers ORDER BY id DESC');
    return $stmt->fetchAll();
  }
}
