<?php

namespace App\Services;

use App\Models\Processo;
use App\Models\ProcessoEvento;
use App\Models\AuditoriaLog;
use Illuminate\Support\Facades\DB;

class ProcessoService
{
    public function criar(array $dados): Processo
    {
        return DB::transaction(function () use ($dados) {
            $numero = Processo::gerarNumero($dados['orgao_id'], $dados['tipo']);
            
            $processo = Processo::create(array_merge($dados, [
                'numero' => $numero,
                'data_abertura' => now(),
                'status' => 'aberto',
            ]));

            // Registra evento de criação
            ProcessoEvento::create([
                'processo_id' => $processo->id,
                'user_id' => auth()->id(),
                'tipo' => 'criacao',
                'titulo' => 'Processo criado',
                'descricao' => "Processo {$processo->numero} criado",
                'icone' => 'plus-circle',
                'cor' => 'green',
            ]);

            AuditoriaLog::registrar(
                'criar',
                'processo',
                "Processo {$processo->numero} criado",
                null,
                $dados['orgao_id'],
                'Processo',
                $processo->id,
                null,
                $processo->toArray()
            );

            return $processo->fresh();
        });
    }

    public function tramitar(Processo $processo, array $dados): mixed
    {
        return DB::transaction(function () use ($processo, $dados) {
            $movimentacao = $processo->movimentacoes()->create([
                'unidade_origem_id' => $processo->unidade_atual_id,
                'unidade_destino_id' => $dados['unidade_destino_id'],
                'user_origem_id' => auth()->id(),
                'user_destino_id' => $dados['user_destino_id'] ?? null,
                'tipo' => $dados['tipo'] ?? 'tramitacao',
                'despacho' => $dados['despacho'] ?? null,
                'status' => 'pendente',
                'data_envio' => now(),
                'urgente' => $dados['urgente'] ?? false,
            ]);

            $processo->update([
                'unidade_atual_id' => $dados['unidade_destino_id'],
                'user_responsavel_id' => $dados['user_destino_id'] ?? null,
                'status' => 'em_analise',
            ]);

            ProcessoEvento::create([
                'processo_id' => $processo->id,
                'user_id' => auth()->id(),
                'tipo' => 'tramitacao',
                'titulo' => 'Processo tramitado',
                'descricao' => "Enviado para {$movimentacao->unidadeDestino->nome}",
                'icone' => 'arrow-right',
                'cor' => 'blue',
            ]);

            AuditoriaLog::registrar(
                'tramitar',
                'processo',
                "Processo {$processo->numero} tramitado",
                null,
                $processo->orgao_id,
                'Processo',
                $processo->id
            );

            return $movimentacao;
        });
    }

    public function receber(Processo $processo, int $movimentacaoId): void
    {
        DB::transaction(function () use ($processo, $movimentacaoId) {
            $movimentacao = $processo->movimentacoes()->findOrFail($movimentacaoId);
            
            $movimentacao->update([
                'status' => 'recebido',
                'data_recebimento' => now(),
            ]);

            ProcessoEvento::create([
                'processo_id' => $processo->id,
                'user_id' => auth()->id(),
                'tipo' => 'recebimento',
                'titulo' => 'Processo recebido',
                'icone' => 'check-circle',
                'cor' => 'green',
            ]);
        });
    }

    public function concluir(Processo $processo, ?string $observacoes = null): void
    {
        DB::transaction(function () use ($processo, $observacoes) {
            $processo->update([
                'status' => 'concluido',
                'data_conclusao' => now(),
                'observacoes' => $observacoes,
            ]);

            ProcessoEvento::create([
                'processo_id' => $processo->id,
                'user_id' => auth()->id(),
                'tipo' => 'conclusao',
                'titulo' => 'Processo concluído',
                'icone' => 'check',
                'cor' => 'green',
            ]);

            AuditoriaLog::registrar(
                'concluir',
                'processo',
                "Processo {$processo->numero} concluído"
            );
        });
    }
}
