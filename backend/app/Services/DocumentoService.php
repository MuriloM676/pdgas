<?php

namespace App\Services;

use App\Models\Documento;
use App\Models\DocumentoArquivo;
use App\Models\DocumentoVersao;
use App\Models\ProcessoEvento;
use App\Models\AuditoriaLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentoService
{
    public function upload(UploadedFile $arquivo, array $dados): Documento
    {
        return DB::transaction(function () use ($arquivo, $dados) {
            // Validações
            $this->validarArquivo($arquivo);

            // Cria documento
            $documento = Documento::create([
                'processo_id' => $dados['processo_id'] ?? null,
                'protocolo_id' => $dados['protocolo_id'] ?? null,
                'documento_tipo_id' => $dados['documento_tipo_id'],
                'orgao_id' => $dados['orgao_id'],
                'unidade_id' => $dados['unidade_id'],
                'user_criacao_id' => auth()->id(),
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'] ?? null,
                'sigilo' => $dados['sigilo'] ?? 'publico',
                'status' => 'finalizado',
                'versao_atual' => 1,
                'tags' => $dados['tags'] ?? [],
            ]);

            // Faz upload do arquivo
            $arquivoData = $this->salvarArquivo($arquivo, $documento);

            // Cria registro do arquivo
            $documentoArquivo = DocumentoArquivo::create(array_merge($arquivoData, [
                'documento_id' => $documento->id,
                'versao' => 1,
                'versao_atual' => true,
                'user_upload_id' => auth()->id(),
            ]));

            // Registra versão
            DocumentoVersao::create([
                'documento_id' => $documento->id,
                'documento_arquivo_id' => $documentoArquivo->id,
                'user_id' => auth()->id(),
                'versao' => 1,
                'acao' => 'upload',
                'motivo' => 'Upload inicial',
            ]);

            // Se vinculado a processo, registra evento
            if ($documento->processo_id) {
                ProcessoEvento::create([
                    'processo_id' => $documento->processo_id,
                    'user_id' => auth()->id(),
                    'tipo' => 'anexo',
                    'titulo' => 'Documento anexado',
                    'descricao' => $documento->titulo,
                    'icone' => 'paperclip',
                    'cor' => 'blue',
                ]);
            }

            AuditoriaLog::registrar(
                'upload',
                'documento',
                "Documento '{$documento->titulo}' enviado"
            );

            return $documento->fresh(['arquivoAtual']);
        });
    }

    public function novaVersao(Documento $documento, UploadedFile $arquivo, string $motivo): DocumentoArquivo
    {
        return DB::transaction(function () use ($documento, $arquivo, $motivo) {
            // Desativa versão atual
            $documento->arquivos()->update(['versao_atual' => false]);

            $novaVersao = $documento->versao_atual + 1;

            // Faz upload
            $arquivoData = $this->salvarArquivo($arquivo, $documento);

            // Cria novo arquivo
            $documentoArquivo = DocumentoArquivo::create(array_merge($arquivoData, [
                'documento_id' => $documento->id,
                'versao' => $novaVersao,
                'versao_atual' => true,
                'user_upload_id' => auth()->id(),
            ]));

            // Registra versão
            DocumentoVersao::create([
                'documento_id' => $documento->id,
                'documento_arquivo_id' => $documentoArquivo->id,
                'user_id' => auth()->id(),
                'versao' => $novaVersao,
                'acao' => 'substituicao',
                'motivo' => $motivo,
            ]);

            $documento->update(['versao_atual' => $novaVersao]);

            AuditoriaLog::registrar(
                'nova_versao',
                'documento',
                "Nova versão do documento '{$documento->titulo}' - v{$novaVersao}"
            );

            return $documentoArquivo;
        });
    }

    protected function validarArquivo(UploadedFile $arquivo): void
    {
        $extensoesPermitidas = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx', 'xls', 'xlsx'];
        $tamanhoMaximo = 100 * 1024 * 1024; // 100MB

        if (!in_array($arquivo->getClientOriginalExtension(), $extensoesPermitidas)) {
            throw new \Exception('Tipo de arquivo não permitido');
        }

        if ($arquivo->getSize() > $tamanhoMaximo) {
            throw new \Exception('Arquivo muito grande. Máximo: 100MB');
        }
    }

    protected function salvarArquivo(UploadedFile $arquivo, Documento $documento): array
    {
        $nomeOriginal = $arquivo->getClientOriginalName();
        $extensao = $arquivo->getClientOriginalExtension();
        $nomeArquivo = Str::uuid() . '.' . $extensao;
        
        $ano = now()->year;
        $mes = now()->month;
        $path = "documentos/{$documento->orgao_id}/{$ano}/{$mes}/{$nomeArquivo}";

        // Upload para S3/MinIO
        Storage::disk('s3')->put($path, file_get_contents($arquivo->getRealPath()));

        // Calcula hash
        $hash = hash_file('sha256', $arquivo->getRealPath());

        return [
            'nome_original' => $nomeOriginal,
            'nome_arquivo' => $nomeArquivo,
            'extensao' => $extensao,
            'mime_type' => $arquivo->getMimeType(),
            'tamanho' => $arquivo->getSize(),
            'hash_sha256' => $hash,
            'storage_driver' => 's3',
            'storage_path' => $path,
            'bucket' => config('filesystems.disks.s3.bucket'),
        ];
    }

    public function download(Documento $documento): array
    {
        $arquivo = $documento->arquivoAtual;

        AuditoriaLog::registrar(
            'download',
            'documento',
            "Download do documento '{$documento->titulo}'"
        );

        \App\Models\AuditoriaAcessoDocumento::registrar(
            $documento->id,
            'download',
            $arquivo->id
        );

        return [
            'url' => $arquivo->url,
            'nome' => $arquivo->nome_original,
        ];
    }

    public function verificarIntegridade(Documento $documento): array
    {
        $resultados = [];

        foreach ($documento->arquivos as $arquivo) {
            $integro = $arquivo->verificarIntegridade();
            $resultados[] = [
                'versao' => $arquivo->versao,
                'integro' => $integro,
                'hash_registrado' => $arquivo->hash_sha256,
                'hash_calculado' => $arquivo->calcularHash(),
            ];
        }

        return $resultados;
    }
}
