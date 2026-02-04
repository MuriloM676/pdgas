<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assinaturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->onDelete('cascade');
            $table->foreignId('documento_arquivo_id')->constrained('documentos_arquivos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('tipo', 50)->default('interna'); // interna, a1, a3, gov_br
            $table->string('status', 50)->default('assinado'); // pendente, assinado, rejeitado, cancelado
            $table->string('hash_documento', 64); // hash do arquivo assinado
            $table->string('hash_assinatura', 64)->nullable(); // hash da assinatura
            $table->text('certificado_digital')->nullable(); // dados do certificado (se ICP)
            $table->string('ip_address', 45);
            $table->string('user_agent')->nullable();
            $table->json('geolocation')->nullable();
            $table->timestamp('data_assinatura');
            $table->text('justificativa_rejeicao')->nullable();
            $table->json('metadados')->nullable();
            $table->timestamps();
            
            $table->index(['documento_id', 'status']);
            $table->index(['user_id', 'data_assinatura']);
            $table->index(['status']);
            $table->index(['hash_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assinaturas');
    }
};
