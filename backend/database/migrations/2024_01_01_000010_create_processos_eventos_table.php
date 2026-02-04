<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos_eventos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->constrained('processos')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('tipo', 100); // criacao, tramitacao, despacho, anexo, assinatura, conclusao
            $table->string('titulo');
            $table->text('descricao')->nullable();
            $table->string('icone', 50)->nullable();
            $table->string('cor', 20)->nullable();
            $table->json('dados')->nullable(); // dados adicionais do evento
            $table->timestamps();
            
            $table->index(['processo_id', 'created_at']);
            $table->index(['tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos_eventos');
    }
};
