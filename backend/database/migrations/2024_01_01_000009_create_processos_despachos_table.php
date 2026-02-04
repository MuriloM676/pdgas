<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('processos_despachos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('processo_id')->constrained('processos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('unidade_id')->constrained('unidades')->onDelete('restrict');
            $table->string('tipo', 50); // despacho, parecer, informacao, decisao
            $table->text('conteudo');
            $table->boolean('publico')->default(true);
            $table->unsignedBigInteger('documento_id')->nullable();
            $table->json('metadados')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['processo_id', 'created_at']);
            $table->index(['user_id']);
            $table->index(['tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('processos_despachos');
    }
};
