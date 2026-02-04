<?php

namespace App\Services;

use App\Models\Protocolo;
use App\Models\AuditoriaLog;
use Illuminate\Support\Facades\DB;

class ProtocoloService
{
    public function criar(array $dados): Protocolo
    {
        return DB::transaction(function () use ($dados) {
            // Gera número do protocolo
            $numeroData = Protocolo::gerarNumero($dados['orgao_id']);
            
            $protocolo = Protocolo::create(array_merge($dados, $numeroData, [
                'data_protocolo' => now(),
                'status' => 'aberto',
            ]));

            AuditoriaLog::registrar(
                'criar',
                'protocolo',
                "Protocolo {$protocolo->numero} criado",
                null,
                $dados['orgao_id'],
                'Protocolo',
                $protocolo->id,
                null,
                $protocolo->toArray()
            );

            return $protocolo->fresh();
        });
    }

    public function converterParaProcesso(Protocolo $protocolo, array $dadosProcesso): mixed
    {
        return DB::transaction(function () use ($protocolo, $dadosProcesso) {
            $processoService = app(ProcessoService::class);
            
            $processo = $processoService->criar(array_merge($dadosProcesso, [
                'protocolo_id' => $protocolo->id,
                'orgao_id' => $protocolo->orgao_id,
                'unidade_atual_id' => $protocolo->unidade_destino_id,
                'unidade_criacao_id' => $protocolo->unidade_origem_id,
                'user_criacao_id' => $protocolo->user_criacao_id,
                'assunto' => $dadosProcesso['assunto'] ?? $protocolo->assunto,
                'prioridade' => $protocolo->prioridade,
                'sigilo' => $protocolo->sigilo,
            ]));

            $protocolo->update([
                'processo_id' => $processo->id,
                'status' => 'convertido',
            ]);

            return $processo;
        });
    }
}
