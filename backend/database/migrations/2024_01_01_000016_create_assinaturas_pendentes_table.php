<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assinaturas_pendentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('status', 50)->default('pendente'); // pendente, assinado, rejeitado, expirado
            $table->integer('ordem')->default(0); // ordem de assinatura
            $table->boolean('obrigatoria')->default(true);
            $table->date('data_limite')->nullable();
            $table->timestamp('data_solicitacao');
            $table->timestamp('data_conclusao')->nullable();
            $table->text('observacoes')->nullable();
            $table->foreignId('assinatura_id')->nullable()->constrained('assinaturas')->onDelete('set null');
            $table->timestamps();
            
            $table->index(['documento_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index(['status', 'data_limite']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assinaturas_pendentes');
    }
};
