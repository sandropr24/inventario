<?php

namespace App\Models;
use CodeIgniter\Model;

class ProductoModel extends Model
{
protected $table = 'productos';
protected $primaryKey = 'id';

protected $allowedFields = [
'nombre',
'categoria_id',
'precio_compra',
'precio_venta',
'stock',
'stock_minimo'
];

}