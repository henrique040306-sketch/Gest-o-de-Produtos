<?php
session_start();

$successMessage = "";
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $successMessage = "Cadastro realizado com sucesso! Agora você pode fazer login.";
}
?>
<?php
require_once __DIR__ . '/../src/Auth.php';
$auth = new Auth($pdo);
$error='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';
  $res = $auth->login($email,$password);
  if ($res['success']) header('Location: index.php');
  else $error = $res['error'] ?? 'Erro';
}
?>

<!doctype html>
<html><head><meta charset="utf-8"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-5" style="max-width:480px">
  <div class="card shadow-sm">
    <div class="card-body p-4">
      <h4 class="mb-3">Entrar</h4>
      <?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
      <form method="post">
        <div class="mb-2"><input name="email" class="form-control" placeholder="Email" required></div>
        <div class="mb-2"><input type="password" name="password" class="form-control" placeholder="Senha" required></div>
        <div class="d-flex justify-content-between"><button class="btn btn-primary">Entrar</button><a href="register.php" class="btn btn-link">Registrar</a></div>
      </form>
    </div>
  </div>
</div>
</body></html>
