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

    public function cadastro()
    {
        return view('cadastro-vendedor');
    }

    public function registrar()
    {
        $regras = [
            'nome' => 'required',
            'email' => 'required|valid_email|is_unique[vendedor.email]',
            'senha' => 'required|min_length[6]',
            'confirmar_senha' => 'required|matches[senha]'
        ];

        if (!$this->validate($regras)) {
            return redirect()->back()
                ->withInput()
                ->with('erros', $this->validator->getErrors());
        }

        $vendedorModel = new vendedorModel();

        $vendedorModel->insert([
            'nome' => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'senha' => password_hash(
                $this->request->getPost('senha'),
                PASSWORD_DEFAULT
            )
        ]);

        return redirect()->to('/login')
            ->with('sucesso', 'Conta criada com sucesso! Faça seu login.');
    }

    public function sair()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
