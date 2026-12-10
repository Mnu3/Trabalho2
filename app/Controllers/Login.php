<?php

namespace App\Controllers;

use App\Models\vendedorModel;

class Login extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function logar()
    {
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        $vendedorModel = new vendedorModel();

        $vendedor = $vendedorModel
            ->where('email', $email)
            ->first();

        if (!$vendedor || !password_verify($senha, $vendedor['senha'])) {
            return redirect()->to('/login')
                ->with('erro', 'E-mail ou senha incorretos!');
        }

        session()->set([
            'id_vendedor' => $vendedor['id_vendedor'],
            'nome_vendedor' => $vendedor['nome'],
            'logado' => true
        ]);

        return redirect()->to('/painel');
    }

    public function sair()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
