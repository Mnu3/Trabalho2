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

    
}
