<?php
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Supplier.php';
if (!Auth::check()) header('Location: login.php');
$s = new Supplier($pdo);
$msg='';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
  $s->create($_POST['name'], $_POST['document'], $_POST['phone'], $_POST['email']);
  $msg='Fornecedor criado';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
  $s->update($_POST['id'], $_POST['name'], $_POST['document'], $_POST['phone'], $_POST['email']);
  $msg='Fornecedor atualizado';
}
if (isset($_GET['delete'])) { $s->delete((int)$_GET['delete']); header('Location: suppliers.php'); exit; }

$suppliers = $s->all();
$edit = null;
if (isset($_GET['edit'])) $edit = $s->find((int)$_GET['edit']);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Fornecedores</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h3>Fornecedores</h3>
  <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
  <div class="card mb-3 p-3">
    <form method="post" class="row g-2">
      <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
      <?php if($edit): ?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif; ?>
      <div class="col-md-6"><input name="name" class="form-control" placeholder="Nome" required value="<?=$edit['name'] ?? ''?>"></div>
      <div class="col-md-6"><input name="document" class="form-control" placeholder="CNPJ/CPF" value="<?=$edit['document'] ?? ''?>"></div>
      <div class="col-md-4"><input name="phone" class="form-control" placeholder="Telefone" value="<?=$edit['phone'] ?? ''?>"></div>
      <div class="col-md-8"><input name="email" class="form-control" placeholder="Email" value="<?=$edit['email'] ?? ''?>"></div>
      <div class="col-12 text-end"><button class="btn btn-primary"><?= $edit ? 'Atualizar' : 'Salvar' ?></button></div>
    </form>
  </div>

  <ul class="list-group">
    <?php foreach($suppliers as $s): ?>
      <li class="list-group-item d-flex justify-content-between"><?=$s['id']?> - <?=$s['name']?> (<?=$s['email']?>)
        <span><a class="btn btn-sm btn-outline-secondary" href="suppliers.php?edit=<?=$s['id']?>">Editar</a> <a class="btn btn-sm btn-danger" href="suppliers.php?delete=<?=$s['id']?>" onclick="return confirm('Excluir fornecedor?')">Excluir</a></span>
      </li>
    <?php endforeach; ?>
  </ul>
  <a href="index.php" class="btn btn-secondary mt-3">Voltar</a>
</div>
</body></html>
