<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function validar()
    {
        $correo = $this->request->getPost('correo');
        $password = $this->request->getPost('password');

        $model = new UsuarioModel();
        $usuario = $model->where('correo', $correo)->first();

        if($usuario && password_verify($password, $usuario['password'])){
            session()->set([
                'id' => $usuario['id'],
                'nombre' => $usuario['nombre'],
                'logged_in' => true
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}