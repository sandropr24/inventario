<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'nombre',
        'correo',
        'password',
        'rol'
    ];

    protected $useTimestamps = false;

    // Buscar usuario por correo (para login)
    public function obtenerPorCorreo($correo)
    {
        return $this->where('correo', $correo)->first();
    }
}