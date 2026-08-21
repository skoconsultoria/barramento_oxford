<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- ADICIONE ESTA LINHA

class User extends Authenticatable
{
    // Adicione o HasApiTokens aqui dentro da classe
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * O Laravel 11 já aceita os Attributes que você tem, 
     * mas se preferir manter o padrão clássico para evitar erros:
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
