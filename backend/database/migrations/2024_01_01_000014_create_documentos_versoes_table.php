<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_versoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->onDelete('cascade');
            $table->foreignId('documento_arquivo_id')->constrained('documentos_arquivos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->integer('versao');
            $table->text('motivo')->nullable();
            $table->string('acao', 50); // upload, substituicao, correcao
            $table->json('diferencas')->nullable(); // diff se aplicável
            $table->timestamps();
            
            $table->index(['documento_id', 'versao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_versoes');
    }
};
