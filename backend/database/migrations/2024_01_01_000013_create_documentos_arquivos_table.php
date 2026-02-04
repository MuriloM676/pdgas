<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_arquivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('documentos')->onDelete('cascade');
            $table->string('nome_original');
            $table->string('nome_arquivo'); // nome no storage
            $table->string('extensao', 10);
            $table->string('mime_type');
            $table->bigInteger('tamanho'); // bytes
            $table->string('hash_sha256', 64); // integridade
            $table->string('storage_driver', 20)->default('s3'); // s3, local
            $table->string('storage_path'); // caminho no storage
            $table->string('bucket')->nullable(); // bucket S3/MinIO
            $table->integer('versao')->default(1);
            $table->boolean('versao_atual')->default(true);
            $table->foreignId('user_upload_id')->constrained('users')->onDelete('restrict');
            $table->text('observacoes')->nullable();
            $table->json('metadados')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['documento_id', 'versao_atual']);
            $table->index(['hash_sha256']);
            $table->index(['versao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_arquivos');
    }
};
