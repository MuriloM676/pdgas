<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orgaos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('sigla', 20);
            $table->string('cnpj', 18)->unique();
            $table->string('esfera', 50); // federal, estadual, municipal
            $table->text('endereco')->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('email')->nullable();
            $table->boolean('ativo')->default(true);
            $table->json('configuracoes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['sigla', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orgaos');
    }
};
