<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DocumentoArquivo;

class VerificarIntegridade extends Command
{
    protected $signature = 'pdgas:verificar-integridade';
    protected $description = 'Verifica a integridade de todos os documentos';

    public function handle(): int
    {
        $this->info('Verificando integridade dos documentos...');

        $arquivos = DocumentoArquivo::all();
        $bar = $this->output->createProgressBar($arquivos->count());

        $totalIntegros = 0;
        $totalCorrompidos = 0;
        $totalErros = 0;
        $corrompidos = [];

        foreach ($arquivos as $arquivo) {
            try {
                if ($arquivo->verificarIntegridade()) {
                    $totalIntegros++;
                } else {
                    $totalCorrompidos++;
                    $corrompidos[] = [
                        'id' => $arquivo->id,
                        'documento_id' => $arquivo->documento_id,
                        'nome' => $arquivo->nome_original,
                    ];
                }

                $bar->advance();
            } catch (\Exception $e) {
                $totalErros++;
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine(2);

        // Relatório
        $this->info('=== RELATÓRIO DE INTEGRIDADE ===');
        $this->line("Total de arquivos: {$arquivos->count()}");
        $this->info("✓ Íntegros: {$totalIntegros}");
        
        if ($totalCorrompidos > 0) {
            $this->error("✗ Corrompidos: {$totalCorrompidos}");
            $this->newLine();
            $this->warn('Arquivos corrompidos:');
            
            foreach ($corrompidos as $corrompido) {
                $this->line("  - ID: {$corrompido['id']} | Doc: {$corrompido['documento_id']} | {$corrompido['nome']}");
            }
        }

        if ($totalErros > 0) {
            $this->warn("⚠ Erros: {$totalErros}");
        }

        return 0;
    }
}
