<?php
session_start();
require_once __DIR__ . '/config.php';

class Auth {
  private $pdo;
  public function __construct($pdo){ $this->pdo = $pdo; }

  private function hashWithSalt($password, $salt){
    return hash('sha256', $salt . $password);
  }

  /**
   * Register a new user using password_hash (recommended).
   */
  public function register($name, $email, $password){
    // basic validation
    if (!$name || !$email || !$password) return ['success'=>false,'error'=>'Dados incompletos'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return ['success'=>false,'error'=>'Email inválido'];

    // check duplicate
    $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) return ['success'=>false,'error'=>'Email já cadastrado'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $this->pdo->prepare('INSERT INTO users (name,email,password,salt) VALUES (?,?,?,NULL)');
    $res = $stmt->execute([$name,$email,$hash]);
    if ($res) return ['success'=>true];
    return ['success'=>false,'error'=>'Erro ao inserir no banco'];
  }

  /**
   * Login: supports legacy SHA-256+salt entries AND modern password_hash.
   * If legacy match is found, it upgrades the stored hash to password_hash()
   */
  public function login($email, $password){
    if (!$email || !$password) return ['success'=>false,'error'=>'Dados incompletos'];
    $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user) return ['success'=>false,'error'=>'Usuário não encontrado'];

    $stored = $user['password'] ?? null;
    $salt = $user['salt'] ?? null;

    // If stored looks like a password_hash (starts with $2y$ or $argon or $P$), use password_verify
    if ($stored && (strpos($stored,'$2y$')===0 || strpos($stored,'$2a$')===0 || strpos($stored,'$argon')===0 || strpos($stored,'$P$')===0)) {
      if (password_verify($password, $stored)) {
        // success
        $_SESSION['user_id'] = $user['id'];
        return ['success'=>true];
      } else {
        return ['success'=>false,'error'=>'Senha incorreta'];
      }
    }

    // legacy sha256+salt support
    if ($salt) {
      $try = $this->hashWithSalt($password, $salt);
      if (hash_equals($try, $stored)) {
        // migrate to password_hash
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $upd = $this->pdo->prepare('UPDATE users SET password = ?, salt = NULL WHERE id = ?');
        $upd->execute([$newHash, $user['id']]);
        $_SESSION['user_id'] = $user['id'];
        return ['success'=>true,'migrated'=>true];
      } else {
        return ['success'=>false,'error'=>'Senha incorreta'];
      }
    }

    // fallback: if stored is raw sha256 hex (length 64) with no salt - try direct comparison
    if ($stored && strlen($stored)===64 && ctype_xdigit($stored)) {
      $try = hash('sha256', $password);
      if (hash_equals($try, $stored)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $upd = $this->pdo->prepare('UPDATE users SET password = ?, salt = NULL WHERE id = ?');
        $upd->execute([$newHash, $user['id']]);
        $_SESSION['user_id'] = $user['id'];
        return ['success'=>true,'migrated'=>true];
      }
    }

    return ['success'=>false,'error'=>'Senha incorreta'];
  }

  public static function check(){
    return !empty($_SESSION['user_id']);
  }

  public static function userId(){
    return $_SESSION['user_id'] ?? null;
  }

  public static function logout(){
    session_unset();
    session_destroy();
  }
}
