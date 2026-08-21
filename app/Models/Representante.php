<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Representante extends Model
{
    protected $table = 'representantes';

    // Definimos uma das chaves apenas para o Laravel não buscar por 'id'
    protected $primaryKey = 'codRepres'; 
    
    // IMPORTANTE: Como não é auto-incremento e é composta
    public $incrementing = false;
    protected $keyType = 'string'; // ou 'int' dependendo do seu banco

    protected $guarded = [];
    public $timestamps = false;
}