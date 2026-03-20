<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Clientes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">
    <div class="mb-3">
        <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary">
            ← Volver al Dashboard
        </a>
    </div>

<h2 class="mb-4">Gestión de Clientes</h2>

<div class="row">

<div class="col-md-4">

<h4>Nuevo Cliente</h4>

<form action="/clientes/guardar" method="post">

<div class="mb-3">
<label>Nombre</label>
<input type="text" name="nombre" class="form-control" required>
</div>

<div class="mb-3">
<label>Teléfono</label>
<input type="text" name="telefono" class="form-control">
</div>

<div class="mb-3">
<label>Dirección</label>
<input type="text" name="direccion" class="form-control">
</div>

<button class="btn btn-primary">
Guardar Cliente
</button>

</form>

</div>


<div class="col-md-8">

<h4>Lista de Clientes</h4>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Teléfono</th>
<th>Dirección</th>
<th>Acciones</th> <!-- 🔥 NUEVO -->
</tr>

</thead>

<tbody>

<?php foreach($clientes as $c): ?>

<tr>

<td><?= $c['id']; ?></td>

<td><?= $c['nombre']; ?></td>

<td><?= $c['telefono']; ?></td>

<td><?= $c['direccion']; ?></td>

<td>
    <a href="<?= base_url('/clientes/eliminar/' . $c['id']) ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">
        🗑 Eliminar
    </a>
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>