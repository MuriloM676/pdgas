<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DocumentoArquivo;

class RecalcularHash extends Command
{
    protected $signature = 'pdgas:recalcular-hash {--documento_id=}';
    protected $description = 'Recalcula o hash SHA256 dos documentos';

    public function handle(): int
    {
        $this->info('Recalculando hash dos documentos...');

        $query = DocumentoArquivo::query();

        if ($this->option('documento_id')) {
            $query->where('documento_id', $this->option('documento_id'));
        }

        $arquivos = $query->get();
        $bar = $this->output->createProgressBar($arquivos->count());

        foreach ($arquivos as $arquivo) {
            try {
                $hashNovo = $arquivo->calcularHash();
                
                if ($hashNovo !== $arquivo->hash_sha256) {
                    $this->newLine();
                    $this->warn("Hash diferente para arquivo ID {$arquivo->id}");
                    $this->line("  Registrado: {$arquivo->hash_sha256}");
                    $this->line("  Calculado:  {$hashNovo}");
                    
                    if ($this->confirm('Atualizar hash?')) {
                        $arquivo->update(['hash_sha256' => $hashNovo]);
                        $this->info('Hash atualizado!');
                    }
                }

                $bar->advance();
            } catch (\Exception $e) {
                $this->newLine();
                $this->error("Erro no arquivo ID {$arquivo->id}: {$e->getMessage()}");
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info('Processo concluído!');

        return 0;
    }
}
