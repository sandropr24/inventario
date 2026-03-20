<?php

namespace App\Controllers;

use App\Models\ProductoModel;
use App\Models\VentaModel;
use App\Models\ClienteModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Verificar sesión
        if(!session()->get('logged_in')){
            return redirect()->to('/login');
        }

        $productoModel = new ProductoModel();
        $ventaModel = new VentaModel();
        $clienteModel = new ClienteModel();

        // Últimas ventas (unimos con clientes para mostrar nombre)
        $ultimasVentas = $ventaModel
            ->join('clientes', 'ventas.cliente_id = clientes.id')
            ->select('ventas.*, clientes.nombre as nombre_cliente')
            ->orderBy('ventas.fecha', 'DESC')
            ->limit(5) // puedes cambiar cuántas mostrar
            ->findAll();

        $data = [
            'totalProductos' => $productoModel->countAll(),
            'totalVentas'    => $ventaModel->countAll(),
            'totalClientes'  => $clienteModel->countAll(),
            'ventasHoy'      => $ventaModel->where('DATE(fecha)', date('Y-m-d'))->selectSum('total')->first()['total'] ?? 0,
            'ultimasVentas'  => $ultimasVentas
        ];

        return view('dashboard', $data);
    }
}