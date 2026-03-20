<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .card:hover {
            transform: scale(1.05);
            transition: 0.3s;
            cursor: pointer;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">INVENTARIO</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/productos') ?>">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/clientes') ?>">Clientes</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/ventas') ?>">Ventas</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= base_url('/logout') ?>">Salir</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4">Bienvenido <?= session()->get('nombre'); ?></h2>
    <p>Resumen rápido de tu inventario y ventas.</p>

    <div class="row g-4 my-4">

        <!-- Total Productos -->
        <div class="col-md-3">
            <a href="<?= base_url('/productos') ?>" style="text-decoration:none;">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Productos</h5>
                        <p class="fs-3"><?= $totalProductos ?? 0 ?></p>
                        <i class="bi bi-box-seam display-6"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Ventas -->
        <div class="col-md-3">
            <a href="<?= base_url('/ventas') ?>" style="text-decoration:none;">
                <div class="card text-white bg-success shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Ventas</h5>
                        <p class="fs-3"><?= $totalVentas ?? 0 ?></p>
                        <i class="bi bi-cash-stack display-6"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- Total Clientes -->
        <div class="col-md-3">
            <a href="<?= base_url('/clientes') ?>" style="text-decoration:none;">
                <div class="card text-white bg-dark shadow">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Clientes</h5>
                        <p class="fs-3"><?= $totalClientes ?? 0 ?></p>
                        <i class="bi bi-people display-6"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- Ventas Hoy -->
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body text-center">
                    <h5 class="card-title">Ventas Hoy</h5>
                    <p class="fs-3">$<?= $ventasHoy ?? 0 ?></p>
                    <i class="bi bi-calendar-check display-6"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabla Últimas Ventas -->
    <h4 class="mt-5">Últimas Ventas</h4>
    <?php if(!empty($ultimasVentas)): ?>
        <table class="table table-bordered table-striped mt-3 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($ultimasVentas as $v): ?>
                <tr>
                    <td><?= $v['id'] ?></td>
                    <td><?= $v['nombre_cliente'] ?></td>
                    <td><?= $v['fecha'] ?></td>
                    <td>$<?= $v['total'] ?></td>
                    <td>
                        <a href="<?= base_url('/ventas/ver/' . $v['id']) ?>" class="btn btn-primary">
                        🔍 Ver
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info mt-3">
            No hay ventas registradas aún.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.ver-detalle').forEach(btn=>{
    btn.addEventListener('click', function(){
        alert('Aquí mostrarías los detalles de la venta ID: ' + this.dataset.id);
    });
});
</script>

</body>
</html>