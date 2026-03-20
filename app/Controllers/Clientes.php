<?php

namespace App\Controllers;
use App\Models\ClienteModel;

class Clientes extends BaseController
{
    public function index()
    {
        $model = new ClienteModel();
        $data['clientes'] = $model->findAll();
        $data['totalClientes'] = $model->countAllResults();
        return view('clientes', $data);
    }

    public function guardar()
    {
        $model = new ClienteModel();
        $model->save([
            'nombre' => $this->request->getPost('nombre'),
            'telefono' => $this->request->getPost('telefono'),
            'direccion' => $this->request->getPost('direccion')
        ]);
        return redirect()->to('/clientes');
    }

    // 🔥 NUEVO MÉTODO ELIMINAR
    public function eliminar($id)
    {
        $model = new ClienteModel();
        $model->delete($id);

        return redirect()->to('/clientes')->with('success', 'Cliente eliminado correctamente');
    }
}