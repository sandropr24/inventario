<?php

namespace App\Controllers;
use App\Models\VentaModel;
use App\Models\DetalleVentaModel;
use App\Models\ClienteModel;
use App\Models\ProductoModel;

class Ventas extends BaseController
{
    public function index()
    {
        $ventaModel = new VentaModel();
        $clienteModel = new ClienteModel();
        $productoModel = new ProductoModel();

        // Traemos clientes y productos para el formulario
        $data['clientes'] = $clienteModel->findAll();
        $data['productos'] = $productoModel->findAll();

        // Traemos las últimas ventas
        $ventas = $ventaModel->join('clientes', 'ventas.cliente_id = clientes.id')
                             ->select('ventas.*, clientes.nombre as nombre_cliente')
                             ->orderBy('ventas.fecha', 'DESC')
                             ->findAll();

        $data['ultimasVentas'] = $ventas;
        $data['totalVentas'] = $ventaModel->countAllResults();

        return view('ventas', $data);
    }

    public function guardar()
    {
        $ventaModel = new VentaModel();
        $detalleModel = new DetalleVentaModel();
        $productoModel = new ProductoModel();

        // Guardar la venta principal
        $total = $this->request->getPost('total') ?? 0;
        $cliente_id = $this->request->getPost('cliente_id');

        if (!$cliente_id) {
            return redirect()->back()->with('error', 'Seleccione un cliente');
        }

        $ventaModel->save([
            'cliente_id' => $cliente_id,
            'usuario_id' => session()->get('id'),
            'total' => $total,
            'fecha' => date('Y-m-d H:i:s')
        ]);

        // ID de la venta recién guardada
        $venta_id = $ventaModel->insertID();

        // Guardar detalle de productos
        $producto_ids = $this->request->getPost('producto_id') ?? [];
        $cantidades   = $this->request->getPost('cantidad') ?? [];
        $precios      = $this->request->getPost('precio') ?? [];

        foreach ($producto_ids as $index => $prod_id) {

            if (empty($prod_id) || !isset($cantidades[$index]) || !isset($precios[$index])) continue;

            $cantidad = (int)$cantidades[$index];
            $precio   = (float)$precios[$index];

            // Guardar detalle
            $detalleModel->save([
                'venta_id'    => $venta_id,
                'producto_id' => $prod_id,
                'cantidad'    => $cantidad,
                'precio'      => $precio
            ]);

            // Actualizar stock
            $producto = $productoModel->find($prod_id);
            if ($producto) {
                $nuevo_stock = $producto['stock'] - $cantidad;
                if ($nuevo_stock < 0) $nuevo_stock = 0;
                $productoModel->update($prod_id, ['stock' => $nuevo_stock]);
            }
        }

        return redirect()->to('/ventas')->with('success', 'Venta registrada correctamente');
    }

    // 🔥 NUEVO MÉTODO (DETALLE DE VENTA)
    public function ver($id)
    {
        $ventaModel = new VentaModel();
        $detalleModel = new DetalleVentaModel();
        $productoModel = new ProductoModel();

        // Traer venta con cliente
        $venta = $ventaModel
            ->join('clientes', 'ventas.cliente_id = clientes.id')
            ->select('ventas.*, clientes.nombre as nombre_cliente')
            ->where('ventas.id', $id)
            ->first();

        // Traer detalles con nombre del producto
        $detalles = $detalleModel
            ->join('productos', 'detalle_venta.producto_id = productos.id')
            ->select('detalle_venta.*, productos.nombre as nombre_producto')
            ->where('venta_id', $id)
            ->findAll();

        $data['venta'] = $venta;
        $data['detalles'] = $detalles;

        return view('detalle_venta', $data);
    }
}