<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orgao_id')->constrained('orgaos')->onDelete('cascade');
            $table->foreignId('unidade_pai_id')->nullable()->constrained('unidades')->onDelete('set null');
            $table->string('nome');
            $table->string('sigla', 50);
            $table->string('tipo', 50); // departamento, divisao, secao, gabinete
            $table->text('endereco')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('responsavel')->nullable();
            $table->boolean('ativo')->default(true);
            $table->boolean('pode_receber_protocolo')->default(true);
            $table->integer('ordem')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['orgao_id', 'ativo']);
            $table->index('sigla');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unidades');
    }
};
