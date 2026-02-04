<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_tipos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('codigo', 50)->unique();
            $table->text('descricao')->nullable();
            $table->string('categoria', 50); // interno, externo, template
            $table->boolean('requer_assinatura')->default(false);
            $table->boolean('ativo')->default(true);
            $table->integer('ordem')->default(0);
            $table->json('configuracoes')->nullable();
            $table->timestamps();
            
            $table->index(['codigo', 'ativo']);
            $table->index('categoria');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_tipos');
    }
};
