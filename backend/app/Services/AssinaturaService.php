<?php

namespace App\Services;

use App\Models\Documento;
use App\Models\Assinatura;
use App\Models\AssinaturaPendente;
use App\Models\ProcessoEvento;
use App\Models\AuditoriaLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AssinaturaService
{
    public function assinar(Documento $documento, string $senha, ?string $justificativa = null): Assinatura
    {
        return DB::transaction(function () use ($documento, $senha, $justificativa) {
            // Valida senha do usuário
            if (!Hash::check($senha, auth()->user()->password)) {
                throw new \Exception('Senha inválida');
            }

            $arquivo = $documento->arquivoAtual;

            // Cria assinatura
            $assinatura = Assinatura::create([
                'documento_id' => $documento->id,
                'documento_arquivo_id' => $arquivo->id,
                'user_id' => auth()->id(),
                'tipo' => 'interna',
                'status' => 'assinado',
                'hash_documento' => $arquivo->hash_sha256,
                'hash_assinatura' => $this->gerarHashAssinatura($documento, auth()->user()),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'data_assinatura' => now(),
                'metadados' => [
                    'justificativa' => $justificativa,
                    'versao' => $arquivo->versao,
                ],
            ]);

            // Marca assinatura pendente como concluída
            AssinaturaPendente::where('documento_id', $documento->id)
                ->where('user_id', auth()->id())
                ->where('status', 'pendente')
                ->update([
                    'status' => 'assinado',
                    'assinatura_id' => $assinatura->id,
                    'data_conclusao' => now(),
                ]);

            // Atualiza documento
            $todasAssinadas = !$documento->assinaturasPendentes()
                ->where('status', 'pendente')
                ->where('obrigatoria', true)
                ->exists();

            if ($todasAssinadas) {
                $documento->update([
                    'assinado' => true,
                    'data_assinatura' => now(),
                    'status' => 'assinado',
                ]);
            }

            // Registra evento no processo
            if ($documento->processo_id) {
                ProcessoEvento::create([
                    'processo_id' => $documento->processo_id,
                    'user_id' => auth()->id(),
                    'tipo' => 'assinatura',
                    'titulo' => 'Documento assinado',
                    'descricao' => $documento->titulo,
                    'icone' => 'pen',
                    'cor' => 'purple',
                ]);
            }

            AuditoriaLog::registrar(
                'assinar',
                'documento',
                "Documento '{$documento->titulo}' assinado"
            );

            // TODO: Gerar PDF com carimbo de assinatura

            return $assinatura;
        });
    }

    public function solicitarAssinatura(Documento $documento, array $assinantes): void
    {
        DB::transaction(function () use ($documento, $assinantes) {
            foreach ($assinantes as $index => $assinante) {
                AssinaturaPendente::create([
                    'documento_id' => $documento->id,
                    'user_id' => $assinante['user_id'],
                    'ordem' => $assinante['ordem'] ?? $index + 1,
                    'obrigatoria' => $assinante['obrigatoria'] ?? true,
                    'data_limite' => $assinante['data_limite'] ?? null,
                    'data_solicitacao' => now(),
                    'observacoes' => $assinante['observacoes'] ?? null,
                ]);
            }

            $documento->update(['status' => 'aguardando_assinatura']);

            AuditoriaLog::registrar(
                'solicitar_assinatura',
                'documento',
                "Assinatura solicitada para documento '{$documento->titulo}'"
            );

            // TODO: Enviar notificação para assinantes
        });
    }

    public function rejeitarAssinatura(AssinaturaPendente $pendente, string $justificativa): void
    {
        DB::transaction(function () use ($pendente, $justificativa) {
            $pendente->update([
                'status' => 'rejeitado',
                'observacoes' => $justificativa,
                'data_conclusao' => now(),
            ]);

            // Cria registro de assinatura rejeitada
            Assinatura::create([
                'documento_id' => $pendente->documento_id,
                'documento_arquivo_id' => $pendente->documento->arquivoAtual->id,
                'user_id' => auth()->id(),
                'tipo' => 'interna',
                'status' => 'rejeitado',
                'hash_documento' => $pendente->documento->arquivoAtual->hash_sha256,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'data_assinatura' => now(),
                'justificativa_rejeicao' => $justificativa,
            ]);

            AuditoriaLog::registrar(
                'rejeitar_assinatura',
                'documento',
                "Assinatura rejeitada para documento '{$pendente->documento->titulo}'"
            );
        });
    }

    protected function gerarHashAssinatura(Documento $documento, $user): string
    {
        $data = [
            'documento_id' => $documento->id,
            'user_id' => $user->id,
            'timestamp' => now()->timestamp,
            'hash_documento' => $documento->arquivoAtual->hash_sha256,
        ];

        return hash('sha256', json_encode($data));
    }
}
