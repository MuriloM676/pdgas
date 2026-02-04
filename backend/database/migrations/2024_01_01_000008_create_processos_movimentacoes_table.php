<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->constrained('processos')->onDelete('cascade');
            $table->foreignId('unidade_origem_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('unidade_destino_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('user_origem_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('user_destino_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('tipo', 50); // tramitacao, devolucao, redistribuicao
            $table->text('despacho')->nullable();
            $table->string('status', 50)->default('pendente'); // pendente, recebido, visualizado
            $table->timestamp('data_envio');
            $table->timestamp('data_recebimento')->nullable();
            $table->timestamp('data_visualizacao')->nullable();
            $table->boolean('urgente')->default(false);
            $table->json('metadados')->nullable();
            $table->timestamps();
            
            $table->index(['processo_id', 'created_at']);
            $table->index(['unidade_destino_id', 'status']);
            $table->index(['user_destino_id', 'status']);
            $table->index(['status', 'data_envio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos_movimentacoes');
    }
};
