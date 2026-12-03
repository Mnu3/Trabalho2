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
        return view('cadastrar');
    }
}
