<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_log_importacao', function (Blueprint $table) {
            $table->id();
            $table->string('origem', 50)->index();
            $table->string('codPedido', 50)->nullable()->index();
            $table->string('pedido_UUID', 50)->nullable()->index();
            $table->string('endpoint', 100)->default('getPedidos');
            $table->text('mensagem_erro');
            $table->json('payload_dados')->nullable(); // Guarda o JSON bruto enviado pela integração
            $table->timestamp('criado_em')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_log_importacao');
    }
};