<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('auditoria_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_type');   // Ex: App\Models\Cliente
            $table->string('log_id');     // Ex: 100-000097
            $table->string('acao');       // INSERT, UPDATE ou DELETE
            $table->json('antes')->nullable();
            $table->json('depois')->nullable();
            $table->string('usuario')->nullable();
            $table->string('ip')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auditoria_logs');
    }
};
