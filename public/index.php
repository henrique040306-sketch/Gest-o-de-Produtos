<?php
require_once __DIR__ . '/../src/Auth.php';
if (!Auth::check()) header('Location: login.php');
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<nav class="navbar navbar-expand bg-white mb-4 shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">Mini Loja</a>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-primary btn-sm" href="products.php">Produtos</a>
      <a class="btn btn-outline-primary btn-sm" href="suppliers.php">Fornecedores</a>
      <a class="btn btn-outline-primary btn-sm" href="catalog.php">Catálogo</a>
      <a class="btn btn-outline-secondary btn-sm" href="cart.php">Cesta</a>
      <a class="btn btn-danger btn-sm" href="logout.php">Sair</a>
    </div>
  </div>
</nav>
<div class="container">
  <h4>Dashboard</h4>
  <div class="row mt-3">
    <div class="col-md-4"><div class="card p-3"><h6>Total Usuários</h6><div id="totUsers" class="display-6">...</div></div></div>
    <div class="col-md-4"><div class="card p-3"><h6>Total Produtos</h6><div id="totProducts" class="display-6">...</div></div></div>
    <div class="col-md-4"><div class="card p-3"><h6>Total Fornecedores</h6><div id="totSuppliers" class="display-6">...</div></div></div>
  </div>
</div>
<script>
async function loadStats(){
  const res = await fetch('ajax.php?action=count_stats');
  const j = await res.json();
  document.getElementById('totUsers').innerText = j.users;
  document.getElementById('totProducts').innerText = j.products;
  document.getElementById('totSuppliers').innerText = j.suppliers;
}
window.onload = loadStats;
</script>
</body></html>
