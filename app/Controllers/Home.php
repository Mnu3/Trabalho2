<?php

namespace App\Controllers;

use App\Models\carroModel;

class Home extends BaseController
{
    public function index(): string
    {
        $carroModel = new carroModel();
        $dados['carros'] = $carroModel->findAll();

        return view('index', $dados);
    }

    public function cadastrar(): string
    {
        if (!session()->get('logado')) {
        return redirect()->to('/login');
        }

        return view('cadastrar');
    }

    public function salvar()
    {
        if (!session()->get('logado')) {
        return redirect()->to('/login');
        }
        
        $regras = [
            'marca' => 'required|max_length[50]',
            'modelo' => 'required|max_length[100]',
            'ano' => 'required|integer',
            'quilometragem' => 'required|integer',
            'preco' => 'required|decimal',
            'descricao' => 'permit_empty'
        ];

        if (!$this->validate($regras)) {
            return redirect()->back()
                ->withInput()
                ->with('erros', $this->validator->getErrors());
        }

        $carroModel = new carroModel();

        $carroModel->insert([
            'id_vendedor' => session()->get('id_vendedor'),
            'marca' => $this->request->getPost('marca'),
            'modelo' => $this->request->getPost('modelo'),
            'ano' => $this->request->getPost('ano'),
            'quilometragem' => $this->request->getPost('quilometragem'),
            'preco' => $this->request->getPost('preco'),
            'descricao' => $this->request->getPost('descricao')
        ]);

        return redirect()->to('/')
            ->with('mensagem', 'Veículo anunciado com sucesso!');
    }
}
    