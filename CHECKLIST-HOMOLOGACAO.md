# PDGAS - Checklist de Homologação

## 1. Infraestrutura

- [ ] Docker Compose está rodando todos os containers
- [ ] PostgreSQL está acessível e com banco criado
- [ ] Redis está funcionando
- [ ] MinIO está acessível e bucket criado
- [ ] Worker de filas está rodando
- [ ] Scheduler está rodando

## 2. Backend (Laravel)

### Instalação
- [ ] Dependências instaladas (`composer install`)
- [ ] Arquivo `.env` configurado
- [ ] Chave da aplicação gerada (`php artisan key:generate`)
- [ ] Migrations executadas (`php artisan migrate`)
- [ ] Seeds executados (`php artisan db:seed`)
- [ ] Storage link criado (`php artisan storage:link`)
- [ ] MinIO configurado (`php artisan pdgas:setup-minio`)

### Funcionalidades
- [ ] Login funciona com credenciais de teste
- [ ] Autenticação via token está funcionando
- [ ] RBAC está aplicado (permissões por perfil)
- [ ] Criação de protocolo funciona
- [ ] Conversão de protocolo para processo funciona
- [ ] Tramitação de processo funciona
- [ ] Upload de documento funciona
- [ ] Hash SHA256 é gerado corretamente
- [ ] Versionamento de documento funciona
- [ ] Assinatura de documento funciona
- [ ] Auditoria registra todas as ações
- [ ] Rate limiting está ativo

### Segurança
- [ ] Senhas são hasheadas
- [ ] Tokens têm expiração
- [ ] Validações de input funcionam
- [ ] Políticas de acesso estão aplicadas
- [ ] Sigilo de documentos é respeitado
- [ ] Logs de acesso são registrados

## 3. Frontend (React)

### Instalação
- [ ] Dependências instaladas (`npm install`)
- [ ] Build de produção funciona (`npm run build`)
- [ ] Servidor de desenvolvimento roda (`npm run dev`)

### Funcionalidades
- [ ] Tela de login carrega
- [ ] Login funciona e redireciona para dashboard
- [ ] Dashboard exibe informações básicas
- [ ] Menu de navegação funciona
- [ ] Telas de Protocolos, Processos e Documentos carregam
- [ ] Logout funciona e limpa sessão
- [ ] Token é salvo no localStorage
- [ ] Redirecionamento para login em caso de 401

### UX/UI
- [ ] Layout responsivo funciona
- [ ] Cores e estilos estão consistentes
- [ ] Ícones são exibidos corretamente
- [ ] Feedback visual de loading
- [ ] Mensagens de erro são exibidas

## 4. Integração

- [ ] Frontend consegue se comunicar com backend
- [ ] CORS está configurado corretamente
- [ ] Upload de arquivos funciona
- [ ] Download de arquivos funciona
- [ ] Requisições retornam dados corretos
- [ ] Paginação funciona
- [ ] Filtros funcionam

## 5. Testes

### Backend
- [ ] Testes unitários passam (`php artisan test`)
- [ ] Teste de autenticação passa
- [ ] Teste de criação de protocolo passa
- [ ] Teste de criação de processo passa
- [ ] Teste de upload de documento passa
- [ ] Teste de assinatura passa
- [ ] Teste de auditoria passa

### Frontend
- [ ] Testes unitários passam (`npm run test`)
- [ ] Teste de componente de login
- [ ] Teste de navegação

## 6. Performance

- [ ] Cache está funcionando (Redis)
- [ ] Filas estão processando jobs
- [ ] Queries N+1 foram otimizadas
- [ ] Índices de banco estão criados
- [ ] Assets do frontend estão minificados

## 7. Documentação

- [ ] README está completo
- [ ] Instruções de instalação estão claras
- [ ] Credenciais de teste estão documentadas
- [ ] Rotas da API estão documentadas
- [ ] Variáveis de ambiente estão documentadas

## 8. Logs e Monitoramento

- [ ] Logs da aplicação são gerados
- [ ] Logs de erro são capturados
- [ ] Auditoria registra todas as ações
- [ ] É possível consultar logs de auditoria

## 9. Backup

- [ ] Comando de backup do banco funciona
- [ ] Backup de documentos pode ser feito
- [ ] Restore de backup foi testado

## 10. Comandos Artisan

- [ ] `pdgas:setup-minio` funciona
- [ ] `pdgas:recalcular-hash` funciona
- [ ] `pdgas:verificar-integridade` funciona
- [ ] `pdgas:seed-demo` cria dados de exemplo (se implementado)

## Critérios de Aceitação

✅ **Mínimo para Homologação:**
- Todos os itens de Infraestrutura
- Todos os itens de Instalação (Backend e Frontend)
- Funcionalidades core: Login, Protocolo, Processo, Documento, Upload
- Segurança básica: Autenticação, RBAC, Hash
- Frontend funcional com navegação básica

✅ **Ideal para Produção:**
- Todos os itens do checklist marcados
- Testes com cobertura > 70%
- Performance testada com carga
- Backup automatizado
- Monitoramento configurado

## Observações

**Credenciais de Teste:**
- Admin: `admin@pdgas.gov.br` / `admin123`
- Protocolo: `protocolo@pdgas.gov.br` / `protocolo123`
- Servidor: `joao.silva@pdgas.gov.br` / `servidor123`
- Chefia: `carlos.mendes@pdgas.gov.br` / `chefia123`

**Portas:**
- Frontend: `http://localhost:5173`
- Backend API: `http://localhost:8080`
- MinIO Console: `http://localhost:9001`
- PostgreSQL: `localhost:5432`

**Comandos Úteis:**
```bash
# Iniciar ambiente
docker compose up -d

# Ver logs
docker compose logs -f

# Executar migrations
docker compose exec app php artisan migrate

# Executar seeds
docker compose exec app php artisan db:seed

# Executar testes
docker compose exec app php artisan test

# Instalar frontend
docker compose exec frontend npm install

# Verificar integridade
docker compose exec app php artisan pdgas:verificar-integridade
```
