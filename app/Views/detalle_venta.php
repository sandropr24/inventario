<!DOCTYPE html>
<html>
<head>
    <title>Detalle de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Detalle de Venta</h2>

    <p><strong>ID:</strong> <?= $venta['id'] ?></p>
    <p><strong>Fecha:</strong> <?= $venta['fecha'] ?></p>
    <p><strong>Total:</strong> $<?= $venta['total'] ?></p>

    <h4>Productos</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach($detalles as $d): ?>
            <tr>
                <td><?= $d['producto'] ?></td>
                <td><?= $d['cantidad'] ?></td>
                <td>$<?= $d['precio'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary">Volver</a>

</div>

</body>
</html>