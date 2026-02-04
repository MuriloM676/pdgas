<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditoria_acessos_documento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->onDelete('cascade');
            $table->foreignId('documento_arquivo_id')->nullable()->constrained('documentos_arquivos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('acao', 50); // visualizar, download, imprimir
            $table->string('ip_address', 45);
            $table->string('user_agent')->nullable();
            $table->timestamps();
            
            $table->index(['documento_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index(['acao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_acessos_documento');
    }
};
