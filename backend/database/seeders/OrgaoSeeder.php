<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Orgao;
use App\Models\Unidade;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OrgaoSeeder extends Seeder
{
    public function run(): void
    {
        // Criar órgão exemplo
        $orgao = Orgao::create([
            'nome' => 'Secretaria de Administração',
            'sigla' => 'SECADM',
            'cnpj' => '00.000.000/0001-00',
            'esfera' => 'estadual',
            'endereco' => 'Rua da Administração, 100 - Centro',
            'telefone' => '(11) 3333-4444',
            'email' => 'contato@secadm.sp.gov.br',
            'ativo' => true,
        ]);

        // Criar unidades
        $gabinete = Unidade::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Gabinete do Secretário',
            'sigla' => 'GAB',
            'tipo' => 'gabinete',
            'ativo' => true,
            'pode_receber_protocolo' => true,
            'ordem' => 1,
        ]);

        $protocolo = Unidade::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Setor de Protocolo',
            'sigla' => 'PROT',
            'tipo' => 'setor',
            'ativo' => true,
            'pode_receber_protocolo' => true,
            'ordem' => 2,
        ]);

        $recursosHumanos = Unidade::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Recursos Humanos',
            'sigla' => 'RH',
            'tipo' => 'departamento',
            'ativo' => true,
            'pode_receber_protocolo' => true,
            'ordem' => 3,
        ]);

        $financeiro = Unidade::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Departamento Financeiro',
            'sigla' => 'FIN',
            'tipo' => 'departamento',
            'ativo' => true,
            'pode_receber_protocolo' => true,
            'ordem' => 4,
        ]);

        // Criar usuário administrador
        $admin = User::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Administrador do Sistema',
            'email' => 'admin@pdgas.gov.br',
            'cpf' => '000.000.000-00',
            'matricula' => '000001',
            'cargo' => 'Administrador de Sistemas',
            'password' => Hash::make('admin123'),
            'ativo' => true,
            'primeiro_acesso' => false,
        ]);

        $admin->assignRole('ADMIN_GERAL');
        $admin->unidades()->attach($gabinete->id, ['padrao' => true, 'ativo' => true]);

        // Criar usuário do protocolo
        $userProtocolo = User::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Maria Santos',
            'email' => 'protocolo@pdgas.gov.br',
            'cpf' => '111.111.111-11',
            'matricula' => '000002',
            'cargo' => 'Atendente de Protocolo',
            'password' => Hash::make('protocolo123'),
            'ativo' => true,
            'primeiro_acesso' => false,
        ]);

        $userProtocolo->assignRole('PROTOCOLO');
        $userProtocolo->unidades()->attach($protocolo->id, ['padrao' => true, 'ativo' => true]);

        // Criar servidor
        $servidor = User::create([
            'orgao_id' => $orgao->id,
            'nome' => 'João Silva',
            'email' => 'joao.silva@pdgas.gov.br',
            'cpf' => '222.222.222-22',
            'matricula' => '000003',
            'cargo' => 'Analista Administrativo',
            'password' => Hash::make('servidor123'),
            'ativo' => true,
            'primeiro_acesso' => false,
        ]);

        $servidor->assignRole('SERVIDOR');
        $servidor->unidades()->attach($recursosHumanos->id, ['padrao' => true, 'ativo' => true]);

        // Criar chefia
        $chefia = User::create([
            'orgao_id' => $orgao->id,
            'nome' => 'Carlos Mendes',
            'email' => 'carlos.mendes@pdgas.gov.br',
            'cpf' => '333.333.333-33',
            'matricula' => '000004',
            'cargo' => 'Diretor Administrativo',
            'password' => Hash::make('chefia123'),
            'ativo' => true,
            'primeiro_acesso' => false,
        ]);

        $chefia->assignRole('CHEFIA');
        $chefia->unidades()->attach($gabinete->id, ['padrao' => true, 'ativo' => true]);
    }
}
