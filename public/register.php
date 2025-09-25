<?php
require_once __DIR__ . '/../src/Auth.php';
$auth = new Auth($pdo);
$error='';
$success='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  if (strlen($password) < 8) $error = 'Senha mínima 8 caracteres';
  else {
    $res = $auth->register($name,$email,$password);
    if ($res['success']) { $success = 'Conta criada. Faça login.'; }
    else $error = $res['error'] ?? 'Erro ao registrar';
  }
}
?>

<!doctype html>
<html><head><meta charset="utf-8"><title>Registrar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4" style="max-width:720px">
  <div class="card shadow-sm p-3">
    <h4>Registrar conta</h4>
    <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?=$success?></div><?php endif; ?>
    <form method="post" class="row g-2">
      <div class="col-md-6"><input name="name" class="form-control" placeholder="Nome" required></div>
      <div class="col-md-6"><input name="email" class="form-control" placeholder="Email" required></div>
      <div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Senha (mín 8)" required></div>
      <div class="col-12 text-end"><button class="btn btn-success">Criar conta</button></div>
    </form>
  </div>
</div>
</body></html>
