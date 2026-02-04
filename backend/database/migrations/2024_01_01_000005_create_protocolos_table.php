<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('protocolos', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 50)->unique();
            $table->integer('ano');
            $table->integer('sequencial');
            $table->string('digito_verificador', 2);
            $table->foreignId('orgao_id')->constrained('orgaos')->onDelete('cascade');
            $table->foreignId('unidade_origem_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('unidade_destino_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('user_criacao_id')->constrained('users')->onDelete('restrict');
            $table->string('tipo', 50); // entrada, interno, saida
            $table->text('assunto');
            $table->string('interessado')->nullable();
            $table->string('cpf_cnpj_interessado', 18)->nullable();
            $table->string('prioridade', 20)->default('normal'); // normal, urgente, urgentissimo
            $table->string('sigilo', 20)->default('publico'); // publico, restrito, secreto
            $table->string('status', 50)->default('aberto'); // aberto, em_analise, concluido, cancelado
            $table->unsignedBigInteger('processo_id')->nullable();
            $table->text('observacoes')->nullable();
            $table->json('metadados')->nullable();
            $table->timestamp('data_protocolo');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['numero']);
            $table->index(['orgao_id', 'ano', 'sequencial']);
            $table->index(['unidade_destino_id', 'status']);
            $table->index(['interessado']);
            $table->index(['data_protocolo']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('protocolos');
    }
};
