<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('processos_despachos', function (Blueprint $table) {
            $table->foreign('documento_id')->references('id')->on('documentos')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('processos_despachos', function (Blueprint $table) {
            $table->dropForeign(['documento_id']);
        });
    }
};
