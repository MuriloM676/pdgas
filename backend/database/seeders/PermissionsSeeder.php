<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Criar perfis
        $roles = [
            'ADMIN_GERAL' => 'Administrador Geral',
            'GESTOR_ORGAO' => 'Gestor de Órgão',
            'PROTOCOLO' => 'Operador de Protocolo',
            'SERVIDOR' => 'Servidor',
            'CHEFIA' => 'Chefia',
            'AUDITOR' => 'Auditor',
            'CONSULTA' => 'Consulta',
        ];

        foreach ($roles as $name => $description) {
            Role::create([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        // Criar permissões (exemplos)
        $permissions = [
            // Protocolos
            'protocolo.criar',
            'protocolo.visualizar',
            'protocolo.editar',
            'protocolo.converter',

            // Processos
            'processo.criar',
            'processo.visualizar',
            'processo.editar',
            'processo.tramitar',
            'processo.receber',
            'processo.concluir',

            // Documentos
            'documento.upload',
            'documento.visualizar',
            'documento.download',
            'documento.versionar',

            // Assinaturas
            'assinatura.assinar',
            'assinatura.solicitar',
            'assinatura.rejeitar',

            // Administração
            'admin.usuarios',
            'admin.unidades',
            'admin.permissoes',

            // Auditoria
            'auditoria.visualizar',
            'auditoria.exportar',
        ];

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Atribuir permissões aos perfis
        $adminGeral = Role::findByName('ADMIN_GERAL');
        $adminGeral->givePermissionTo(Permission::all());

        $gestor = Role::findByName('GESTOR_ORGAO');
        $gestor->givePermissionTo([
            'protocolo.criar', 'protocolo.visualizar', 'protocolo.editar',
            'processo.criar', 'processo.visualizar', 'processo.editar',
            'documento.upload', 'documento.visualizar',
            'admin.usuarios', 'admin.unidades',
        ]);

        $protocolo = Role::findByName('PROTOCOLO');
        $protocolo->givePermissionTo([
            'protocolo.criar', 'protocolo.visualizar', 'protocolo.editar', 'protocolo.converter',
            'processo.criar', 'processo.visualizar',
            'documento.upload', 'documento.visualizar',
        ]);

        $servidor = Role::findByName('SERVIDOR');
        $servidor->givePermissionTo([
            'protocolo.visualizar',
            'processo.visualizar', 'processo.tramitar', 'processo.receber',
            'documento.upload', 'documento.visualizar', 'documento.download',
        ]);

        $chefia = Role::findByName('CHEFIA');
        $chefia->givePermissionTo([
            'protocolo.visualizar',
            'processo.visualizar', 'processo.tramitar', 'processo.concluir',
            'documento.upload', 'documento.visualizar', 'documento.download',
            'assinatura.assinar', 'assinatura.solicitar',
        ]);

        $auditor = Role::findByName('AUDITOR');
        $auditor->givePermissionTo([
            'protocolo.visualizar',
            'processo.visualizar',
            'documento.visualizar',
            'auditoria.visualizar', 'auditoria.exportar',
        ]);

        $consulta = Role::findByName('CONSULTA');
        $consulta->givePermissionTo([
            'protocolo.visualizar',
            'processo.visualizar',
            'documento.visualizar',
        ]);
    }
}
