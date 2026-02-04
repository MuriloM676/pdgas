<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DocumentoTipo;

class DocumentoTipoSeeder extends Seeder
{
    public function run(): void
    {
        $tipos = [
            [
                'nome' => 'Ofício',
                'codigo' => 'OFICIO',
                'descricao' => 'Documento oficial de comunicação externa',
                'categoria' => 'externo',
                'requer_assinatura' => true,
                'ativo' => true,
                'ordem' => 1,
            ],
            [
                'nome' => 'Memorando',
                'codigo' => 'MEMORANDO',
                'descricao' => 'Comunicação interna entre unidades',
                'categoria' => 'interno',
                'requer_assinatura' => true,
                'ativo' => true,
                'ordem' => 2,
            ],
            [
                'nome' => 'Despacho',
                'codigo' => 'DESPACHO',
                'descricao' => 'Decisão ou encaminhamento em processo',
                'categoria' => 'interno',
                'requer_assinatura' => true,
                'ativo' => true,
                'ordem' => 3,
            ],
            [
                'nome' => 'Parecer',
                'codigo' => 'PARECER',
                'descricao' => 'Análise técnica ou jurídica',
                'categoria' => 'interno',
                'requer_assinatura' => true,
                'ativo' => true,
                'ordem' => 4,
            ],
            [
                'nome' => 'Termo',
                'codigo' => 'TERMO',
                'descricao' => 'Registro formal de ato ou fato',
                'categoria' => 'interno',
                'requer_assinatura' => true,
                'ativo' => true,
                'ordem' => 5,
            ],
            [
                'nome' => 'Certidão',
                'codigo' => 'CERTIDAO',
                'descricao' => 'Atestado de situação ou fato',
                'categoria' => 'externo',
                'requer_assinatura' => true,
                'ativo' => true,
                'ordem' => 6,
            ],
            [
                'nome' => 'Anexo',
                'codigo' => 'ANEXO',
                'descricao' => 'Documento complementar anexado ao processo',
                'categoria' => 'externo',
                'requer_assinatura' => false,
                'ativo' => true,
                'ordem' => 7,
            ],
            [
                'nome' => 'Comprovante',
                'codigo' => 'COMPROVANTE',
                'descricao' => 'Documento comprobatório',
                'categoria' => 'externo',
                'requer_assinatura' => false,
                'ativo' => true,
                'ordem' => 8,
            ],
        ];

        foreach ($tipos as $tipo) {
            DocumentoTipo::create($tipo);
        }
    }
}
