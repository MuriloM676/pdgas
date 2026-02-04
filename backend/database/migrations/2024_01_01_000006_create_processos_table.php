<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 50)->unique();
            $table->foreignId('orgao_id')->constrained('orgaos')->onDelete('cascade');
            $table->foreignId('unidade_atual_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('unidade_criacao_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('user_criacao_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('user_responsavel_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('protocolo_id')->nullable()->constrained('protocolos')->onDelete('set null');
            $table->string('tipo', 100); // sindicancia, licitacao, contrato, recurso, denuncia, memorando
            $table->text('assunto');
            $table->string('prioridade', 20)->default('normal');
            $table->string('sigilo', 20)->default('publico');
            $table->string('status', 50)->default('aberto'); // aberto, em_analise, aguardando_assinatura, concluido, arquivado, cancelado
            $table->date('data_abertura');
            $table->date('data_prazo')->nullable();
            $table->date('data_conclusao')->nullable();
            $table->integer('dias_prazo')->nullable();
            $table->boolean('prazo_vencido')->default(false);
            $table->text('observacoes')->nullable();
            $table->json('metadados')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['numero']);
            $table->index(['orgao_id', 'status']);
            $table->index(['unidade_atual_id', 'status']);
            $table->index(['user_responsavel_id']);
            $table->index(['tipo']);
            $table->index(['status']);
            $table->index(['prazo_vencido', 'data_prazo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos');
    }
};
