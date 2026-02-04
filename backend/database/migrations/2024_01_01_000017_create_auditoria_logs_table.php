<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditoria_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('orgao_id')->nullable()->constrained('orgaos')->onDelete('cascade');
            $table->string('acao', 100); // login, logout, criar, editar, excluir, tramitar, assinar, download
            $table->string('modulo', 50); // protocolo, processo, documento, usuario
            $table->string('entidade', 100)->nullable(); // nome da model
            $table->unsignedBigInteger('entidade_id')->nullable(); // ID do registro afetado
            $table->text('descricao');
            $table->json('dados_antigos')->nullable(); // antes da alteração
            $table->json('dados_novos')->nullable(); // depois da alteração
            $table->string('ip_address', 45);
            $table->string('user_agent')->nullable();
            $table->json('contexto')->nullable(); // dados adicionais
            $table->timestamps();
            
            $table->index(['user_id', 'created_at']);
            $table->index(['orgao_id', 'created_at']);
            $table->index(['acao', 'modulo']);
            $table->index(['entidade', 'entidade_id']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_logs');
    }
};
