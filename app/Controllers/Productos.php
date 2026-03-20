<?php

namespace App\Controllers;

use App\Models\ProductoModel;

class Productos extends BaseController
{

public function index()
{

$model = new ProductoModel();

$data['productos'] = $model->findAll();

return view('productos',$data);

}

public function guardar()
{

$model = new ProductoModel();

$model->save([

'nombre'=>$this->request->getPost('nombre'),
'precio_compra'=>$this->request->getPost('precio_compra'),
'precio_venta'=>$this->request->getPost('precio_venta'),
'stock'=>$this->request->getPost('stock')

]);

return redirect()->to('/productos');

}

}