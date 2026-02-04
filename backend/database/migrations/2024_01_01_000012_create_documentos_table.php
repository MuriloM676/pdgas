<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->nullable()->constrained('processos')->onDelete('cascade');
            $table->foreignId('protocolo_id')->nullable()->constrained('protocolos')->onDelete('cascade');
            $table->foreignId('documento_tipo_id')->constrained('documentos_tipos')->onDelete('restrict');
            $table->foreignId('orgao_id')->constrained('orgaos')->onDelete('cascade');
            $table->foreignId('unidade_id')->constrained('unidades')->onDelete('restrict');
            $table->foreignId('user_criacao_id')->constrained('users')->onDelete('restrict');
            $table->string('numero', 100)->nullable();
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->string('sigilo', 20)->default('publico');
            $table->string('status', 50)->default('rascunho'); // rascunho, finalizado, assinado, cancelado
            $table->integer('versao_atual')->default(1);
            $table->boolean('assinado')->default(false);
            $table->timestamp('data_assinatura')->nullable();
            $table->json('tags')->nullable();
            $table->json('metadados')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['processo_id']);
            $table->index(['protocolo_id']);
            $table->index(['orgao_id', 'status']);
            $table->index(['unidade_id']);
            $table->index(['user_criacao_id']);
            $table->index(['status']);
            $table->index(['numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
