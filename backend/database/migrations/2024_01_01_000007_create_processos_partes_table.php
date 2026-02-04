<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos_partes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->constrained('processos')->onDelete('cascade');
            $table->string('tipo', 50); // interessado, requerente, requerido, testemunha
            $table->string('pessoa_tipo', 20); // fisica, juridica
            $table->string('nome');
            $table->string('cpf_cnpj', 18)->nullable();
            $table->string('rg', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->text('endereco')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
            
            $table->index(['processo_id', 'tipo']);
            $table->index('cpf_cnpj');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos_partes');
    }
};
