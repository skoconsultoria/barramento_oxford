<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Marca extends Model
{
    protected $table = 'marcas';

    // Definimos uma das chaves apenas para o Laravel não buscar por 'id'
    protected $primaryKey = 'codMarca'; 
    
    // IMPORTANTE: Como não é auto-incremento e é composta
    public $incrementing = false;
    protected $keyType = 'string'; // ou 'int' dependendo do seu banco

    protected $guarded = [];
    public $timestamps = false;
}