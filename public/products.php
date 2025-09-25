<?php
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Product.php';
require_once __DIR__ . '/../src/Supplier.php';
if (!Auth::check()) header('Location: login.php');
$prod = new Product($pdo);
$suppl = new Supplier($pdo);
$message='';

// handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
  $prod->create($_POST['name'], $_POST['price'], $_POST['supplier_id'] ?: null, $_POST['sku'], $_POST['description']);
  $message = 'Produto criado';
}

// handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
  $prod->update($_POST['id'], $_POST['name'], $_POST['price'], $_POST['supplier_id'] ?: null, $_POST['sku'], $_POST['description']);
  $message = 'Produto atualizado';
}

// handle delete via GET ?delete=id
if (isset($_GET['delete'])) {
  $prod->delete((int)$_GET['delete']);
  header('Location: products.php'); exit;
}

$products = $prod->all();
$suppliers = $suppl->all();
$edit = null;
if (isset($_GET['edit'])) $edit = $prod->find((int)$_GET['edit']);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Produtos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h3>Produtos</h3>
  <?php if($message): ?><div class="alert alert-success"><?=$message?></div><?php endif; ?>
  <div class="card mb-3 p-3">
    <form method="post" class="row g-2">
      <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
      <?php if($edit): ?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif; ?>
      <div class="col-md-4"><input name="name" class="form-control" placeholder="Nome" required value="<?=$edit['name'] ?? ''?>"></div>
      <div class="col-md-2"><input name="price" type="number" step="0.01" class="form-control" placeholder="Preço" required value="<?=$edit['price'] ?? ''?>"></div>
      <div class="col-md-3">
        <select name="supplier_id" class="form-control">
          <option value="">Sem fornecedor</option>
          <?php foreach($suppliers as $s): ?>
            <option value="<?=$s['id']?>" <?= (isset($edit['supplier_id']) && $edit['supplier_id']==$s['id']) ? 'selected' : '' ?>><?=$s['name']?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><input name="sku" class="form-control" placeholder="SKU" value="<?=$edit['sku'] ?? ''?>"></div>
      <div class="col-12"><textarea name="description" class="form-control" placeholder="Descrição"><?=$edit['description'] ?? ''?></textarea></div>
      <div class="col-12 text-end"><button class="btn btn-primary"><?= $edit ? 'Atualizar' : 'Salvar' ?></button></div>
    </form>
  </div>

  <table class="table"><thead><tr><th>#</th><th>Nome</th><th>Preço</th><th>Fornecedor</th><th>Ações</th></tr></thead><tbody>
  <?php foreach($products as $p): ?>
    <tr><td><?=$p['id']?></td><td><?=$p['name']?></td><td>R$ <?=number_format($p['price'],2,',','.')?></td><td><?=$p['supplier_name']?></td>
    <td><a class="btn btn-sm btn-outline-secondary" href="products.php?edit=<?=$p['id']?>">Editar</a> <a class="btn btn-sm btn-danger" href="products.php?delete=<?=$p['id']?>" onclick="return confirm('Excluir produto?')">Excluir</a></td></tr>
  <?php endforeach; ?>
  </tbody></table>
  <a href="index.php" class="btn btn-secondary">Voltar</a>
</div>
</body></html>
