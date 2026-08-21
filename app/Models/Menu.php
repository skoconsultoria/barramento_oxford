<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'nome', 'rota', 'icone', 'parent_id', 'ordem'
    ];

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('ordem');
    }
}
