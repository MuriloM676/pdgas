<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Aws\S3\S3Client;

class SetupMinIO extends Command
{
    protected $signature = 'pdgas:setup-minio';
    protected $description = 'Configura o MinIO criando o bucket necessário';

    public function handle(): int
    {
        $this->info('Configurando MinIO...');

        try {
            $s3Client = new S3Client([
                'version' => 'latest',
                'region' => config('filesystems.disks.s3.region'),
                'endpoint' => config('filesystems.disks.s3.endpoint'),
                'use_path_style_endpoint' => true,
                'credentials' => [
                    'key' => config('filesystems.disks.s3.key'),
                    'secret' => config('filesystems.disks.s3.secret'),
                ],
            ]);

            $bucket = config('filesystems.disks.s3.bucket');

            // Verifica se o bucket existe
            if (!$s3Client->doesBucketExist($bucket)) {
                $this->info("Criando bucket: {$bucket}");
                $s3Client->createBucket(['Bucket' => $bucket]);
                $this->info("Bucket criado com sucesso!");
            } else {
                $this->info("Bucket já existe: {$bucket}");
            }

            // Testa o upload
            $testFile = 'test.txt';
            Storage::disk('s3')->put($testFile, 'PDGAS - Teste de configuração');
            
            if (Storage::disk('s3')->exists($testFile)) {
                $this->info('Teste de upload: OK');
                Storage::disk('s3')->delete($testFile);
            }

            $this->info('MinIO configurado com sucesso!');
            return 0;

        } catch (\Exception $e) {
            $this->error('Erro ao configurar MinIO: ' . $e->getMessage());
            return 1;
        }
    }
}
