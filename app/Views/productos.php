<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Productos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="mb-3">
    <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary">
        ← Volver al Dashboard
    </a>

<h2 class="mb-4 text-center">Gestión de Productos</h2>

<div class="row">

<!-- Formulario de Nuevo Producto -->
<div class="col-md-5">
<div class="card shadow-sm mb-4">
<div class="card-body">

<h5 class="card-title mb-3">Agregar Nuevo Producto</h5>

<form action="<?= base_url('/productos/guardar') ?>" method="post">

<input type="text" name="nombre" placeholder="Nombre del producto" class="form-control mb-3" required>
<input type="number" name="precio_compra" placeholder="Precio de compra" class="form-control mb-3" step="0.01" required>
<input type="number" name="precio_venta" placeholder="Precio de venta" class="form-control mb-3" step="0.01" required>
<input type="number" name="stock" placeholder="Stock disponible" class="form-control mb-3" min="0" required>

<button class="btn btn-primary w-100">Guardar Producto</button>
</form>

</div>
</div>
</div>

<!-- Tabla de Productos -->
<div class="col-md-7">
<div class="card shadow-sm mb-4">
<div class="card-body">

<h5 class="card-title mb-3 text-center">Lista de Productos</h5>

<?php if(!empty($productos)): ?>
<div class="table-responsive">
<table class="table table-striped table-bordered align-middle text-center">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Producto</th>
<th>Precio Venta</th>
<th>Stock</th>
</tr>
</thead>
<tbody>
<?php foreach($productos as $p): ?>
<tr>
<td><?= esc($p['id']) ?></td>
<td><?= esc($p['nombre']) ?></td>
<td>S/. <?= number_format($p['precio_venta'], 2) ?></td>
<td><?= esc($p['stock']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="alert alert-info text-center">No hay productos registrados aún.</div>
<?php endif; ?>

</div>
</div>
</div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>