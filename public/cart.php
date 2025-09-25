<?php
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Cart.php';
if (!Auth::check()) header('Location: login.php');
$cart = new Cart($pdo);
$user_id = Auth::userId();

// handle remove
if (isset($_GET['remove'])) {
  $cart->removeItem($user_id, (int)$_GET['remove']);
  header('Location: cart.php'); exit;
}

// handle empty
if (isset($_GET['empty'])) {
  $cart->emptyCart($user_id);
  header('Location: cart.php'); exit;
}

$items = $cart->itemsForUser($user_id);
$summary = $cart->summary($user_id);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Cesta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h3>Sua Cesta</h3>
  <?php if(empty($items)): ?><div class="alert alert-info">Cesta vazia</div><?php else: ?>
  <ul class="list-group mb-3">
    <?php foreach($items as $it): ?>
      <li class="list-group-item d-flex justify-content-between"><?=$it['name']?> - R$ <?=number_format($it['price'],2,',','.')?>
      <a class="btn btn-sm btn-danger" href="cart.php?remove=<?=$it['id']?>" onclick="return confirm('Remover item?')">Remover</a></li>
    <?php endforeach; ?>
  </ul>
  <div><strong>Total de itens:</strong> <?=$summary['total_items']?> &nbsp; <strong>Valor total:</strong> R$ <?=number_format($summary['total_price'],2,',','.')?></div>
  <?php endif; ?>
  <div class="mt-3">
    <a class="btn btn-outline-danger" href="cart.php?empty=1" onclick="return confirm('Esvaziar cesta?')">Esvaziar cesta</a>
    <a href="catalog.php" class="btn btn-primary">Continuar comprando</a>
    <a href="index.php" class="btn btn-secondary">Voltar</a>
  </div>
</div>
</body></html>
