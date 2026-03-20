<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Venta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="mb-3">
    <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary">
        ← Volver al Dashboard
    </a>
</div>
<h2 class="mb-4 text-center">Registrar Venta</h2>

<form action="/ventas/guardar" method="post" id="formVenta">

<div class="row g-3 mb-3">

    <div class="col-md-4">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control" required>
            <option value="">-- Seleccionar Cliente --</option>
            <?php foreach($clientes as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label>Producto</label>
        <select id="productoSelect" class="form-control">
            <option value="">-- Seleccionar Producto --</option>
            <?php foreach($productos as $p): ?>
                <option value="<?= $p['id'] ?>" data-precio="<?= $p['precio_venta'] ?>" data-nombre="<?= $p['nombre'] ?>">
                    <?= $p['nombre'] ?> (S/. <?= number_format($p['precio_venta'], 2) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-2">
        <label>Cantidad</label>
        <input type="number" id="cantidadInput" class="form-control" min="1" value="1">
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <button type="button" class="btn btn-primary w-100" id="agregarProducto">Agregar</button>
    </div>

</div>

<h4>Productos Seleccionados</h4>
<table class="table table-bordered" id="tablaVenta">
<thead class="table-dark">
<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio Unitario</th>
<th>Subtotal</th>
<th>Acción</th>
</tr>
</thead>
<tbody></tbody>
<tfoot>
<tr>
<th colspan="3" class="text-end">Total:</th>
<th id="totalVenta">S/. 0.00</th>
<th></th>
</tr>
</tfoot>
</table>

<input type="hidden" name="total" id="inputTotal" value="0">

<button class="btn btn-success mt-3 w-100">Registrar Venta</button>
</form>
</div>

<script>
const productos = [];
const tablaBody = document.querySelector('#tablaVenta tbody');
const totalVentaEl = document.getElementById('totalVenta');
const inputTotal = document.getElementById('inputTotal');

document.getElementById('agregarProducto').addEventListener('click', () => {
    const select = document.getElementById('productoSelect');
    const cantidad = parseInt(document.getElementById('cantidadInput').value);
    if (!select.value || cantidad < 1) return alert('Seleccione producto y cantidad válida');

    const id = select.value;
    const nombre = select.selectedOptions[0].dataset.nombre;
    const precio = parseFloat(select.selectedOptions[0].dataset.precio);

    // Verificar si ya existe el producto en la lista
    const index = productos.findIndex(p => p.id == id);
    if (index >= 0) {
        productos[index].cantidad += cantidad;
    } else {
        productos.push({id, nombre, cantidad, precio});
    }

    renderTabla();
});

function renderTabla() {
    tablaBody.innerHTML = '';
    let total = 0;

    productos.forEach((p, i) => {
        const subtotal = p.cantidad * p.precio;
        total += subtotal;

        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${p.nombre}<input type="hidden" name="producto_id[]" value="${p.id}"></td>
            <td>${p.cantidad}<input type="hidden" name="cantidad[]" value="${p.cantidad}"></td>
            <td>S/. ${p.precio.toFixed(2)}</td>
            <td>S/. ${subtotal.toFixed(2)}</td>
            <td><button type="button" class="btn btn-sm btn-danger" onclick="eliminarProducto(${i})">Eliminar</button></td>
        `;
        tablaBody.appendChild(row);
    });

    totalVentaEl.textContent = `S/. ${total.toFixed(2)}`;
    inputTotal.value = total.toFixed(2);
}

function eliminarProducto(index) {
    productos.splice(index, 1);
    renderTabla();
}
</script>
</body>
</html>