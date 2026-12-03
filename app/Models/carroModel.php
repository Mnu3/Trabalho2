<?php

namespace App\Models;

use CodeIgniter\Model;

class carroModel extends Model
{
    protected $table = 'carro';
    protected $primaryKey = 'id_carro';

    protected $allowedFields = [
        'id_vendedor',
        'marca',
        'modelo',
        'ano',
        'quilometragem',
        'preco',
        'descricao'
    ];
}