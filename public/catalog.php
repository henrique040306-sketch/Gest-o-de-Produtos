<?php
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/Product.php';
require_once __DIR__ . '/../src/Cart.php';
if (!Auth::check()) header('Location: login.php');
$prod = new Product($pdo);
$products = $prod->all();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Catálogo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
  <h3>Catálogo</h3>
  <form id="catalogForm">
    <div class="row">
      <?php foreach($products as $p): ?>
        <div class="col-md-4">
          <div class="card mb-3 p-2">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="product_ids[]" value="<?=$p['id']?>" id="p<?=$p['id']?>">
              <label class="form-check-label" for="p<?=$p['id']?>"><strong><?=$p['name']?></strong><br>R$ <?=number_format($p['price'],2,',','.')?><br><small><?=$p['supplier_name']?></small></label>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <button type="button" id="addToCartBtn" class="btn btn-primary">Adicionar selecionados à cesta</button>
  </form>
  <a href="index.php" class="btn btn-secondary mt-3">Voltar</a>
</div>

<script>
document.getElementById('addToCartBtn').addEventListener('click', async function(){
  const checked = Array.from(document.querySelectorAll('input[name="product_ids[]"]:checked')).map(i=>i.value);
  if (checked.length === 0) { alert('Selecione ao menos 1 produto.'); return; }
  const res = await fetch('ajax.php', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({action:'add_to_cart', product_ids: checked})
  });
  const json = await res.json();
  if (json.success) { alert('Produtos adicionados à cesta'); window.location.href='cart.php'; }
  else alert('Erro: ' + (json.error || ''));
});
</script>
</body></html>
