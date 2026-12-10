<?php

namespace App\Models;

use CodeIgniter\Model;

class vendedorModel extends Model
{
    protected $table = 'vendedor';
    protected $primaryKey = 'id_vendedor';

    protected $allowedFields = [
        'nome',
        'email',
        'senha'
    ];
}