<?php

namespace App\Controllers;

use App\Models\carroModel;

class Painel extends BaseController
{
    public function index()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }
        $carroModel = new carroModel();

        $dados['carros'] = $carroModel
            ->where('id_vendedor', session()->get('id_vendedor'))
            ->findAll();

        return view('painel', $dados);
    }

    public function editar($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $carroModel = new carroModel();

        $carro = $carroModel
            ->where('id_carro', $id)
            ->where('id_vendedor', session()->get('id_vendedor'))
            ->first();

        if (!$carro) {
            return redirect()->to('/painel');
        }

        return view('editar', ['carro' => $carro]);
    }

    public function atualizar($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $carroModel = new carroModel();

        $carro = $carroModel
            ->where('id_carro', $id)
            ->where('id_vendedor', session()->get('id_vendedor'))
            ->first();

        if (!$carro) {
            return redirect()->to('/painel');
        }

        $carroModel->update($id, [
            'marca' => $this->request->getPost('marca'),
            'modelo' => $this->request->getPost('modelo'),
            'ano' => $this->request->getPost('ano'),
            'quilometragem' => $this->request->getPost('quilometragem'),
            'preco' => $this->request->getPost('preco'),
            'descricao' => $this->request->getPost('descricao')
        ]);

        return redirect()->to('/painel');
    }

    public function excluir($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $carroModel = new carroModel();

        $carro = $carroModel
            ->where('id_carro', $id)
            ->where('id_vendedor', session()->get('id_vendedor'))
            ->first();

        if ($carro) {
            $carroModel->delete($id);
        }

        return redirect()->to('/painel');
    }

    
}
