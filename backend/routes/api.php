<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProtocoloController;
use App\Http\Controllers\API\ProcessoController;
use App\Http\Controllers\API\DocumentoController;
use App\Http\Controllers\API\AssinaturaController;

// Rotas públicas
Route::post('/login', [AuthController::class, 'login']);

// Rotas autenticadas
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Protocolos
    Route::apiResource('protocolos', ProtocoloController::class);
    Route::post('/protocolos/{protocolo}/converter-processo', [ProtocoloController::class, 'converterProcesso']);

    // Processos
    Route::apiResource('processos', ProcessoController::class);
    Route::post('/processos/{processo}/tramitar', [ProcessoController::class, 'tramitar']);
    Route::post('/processos/{processo}/receber/{movimentacao}', [ProcessoController::class, 'receber']);
    Route::post('/processos/{processo}/concluir', [ProcessoController::class, 'concluir']);

    // Documentos
    Route::apiResource('documentos', DocumentoController::class)->except(['update', 'destroy']);
    Route::get('/documentos/{documento}/download', [DocumentoController::class, 'download']);
    Route::post('/documentos/{documento}/nova-versao', [DocumentoController::class, 'novaVersao']);
    Route::get('/documentos/{documento}/verificar-integridade', [DocumentoController::class, 'verificarIntegridade']);

    // Assinaturas
    Route::post('/documentos/{documento}/assinar', [AssinaturaController::class, 'assinar']);
    Route::post('/documentos/{documento}/solicitar-assinatura', [AssinaturaController::class, 'solicitarAssinatura']);
    Route::get('/assinaturas/pendentes', [AssinaturaController::class, 'pendentes']);
    Route::post('/assinaturas-pendentes/{pendente}/rejeitar', [AssinaturaController::class, 'rejeitar']);
});
