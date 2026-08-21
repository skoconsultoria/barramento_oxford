<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class GerarTokenCommand extends Command
{
    protected $signature = 'token:gerar';
    protected $description = 'Gera um token permanente Sanctum';

    public function handle()
    {
        $user = User::first();
        if (!$user) {
            $this->error('Nenhum usuário encontrado.');
            return;
        }

        $user->tokens()->delete();
        $token = $user->createToken('token-fixo-barramento')->plainTextToken;

        $this->info("TOKEN GERADO COM SUCESSO:");
        $this->line($token);
    }
}