# PDGAS - Protocolo Digital + GED + Assinatura

Sistema governamental completo para gestão de protocolos, processos administrativos, documentos e assinaturas digitais.

## 🎯 Características Principais

- **Protocolo Digital**: Registro e controle de protocolos com numeração única
- **Gestão de Processos**: Workflow completo de tramitação entre unidades
- **GED**: Gestão eletrônica de documentos com versionamento e integridade por hash
- **Assinatura Digital**: Sistema de assinatura com auditoria completa
- **Multi-órgão/Multi-unidade**: Suporte a múltiplos órgãos e unidades
- **RBAC Completo**: Controle de acesso granular por perfis
- **Auditoria Total**: Trilha completa de todas as operações
- **LGPD Compliance**: Logs e controles alinhados à LGPD

## 🏗️ Arquitetura

### Backend
- **PHP 8.3** + **Laravel 11**
- PostgreSQL 16
- Redis (cache + queues + rate limit)
- MinIO (S3-compatible storage)

### Frontend
- **React 18** + **TypeScript**
- Vite
- TailwindCSS
- React Query
- React Router

### Infraestrutura
- Docker + Docker Compose
- Nginx
- Supervisor (workers e scheduler)

## 📋 Perfis de Acesso

- **ADMIN_GERAL**: Administração completa do sistema
- **GESTOR_ORGAO**: Gestão de órgãos e unidades
- **PROTOCOLO**: Criação e gestão de protocolos
- **SERVIDOR**: Tramitação e despachos
- **CHEFIA**: Aprovações e assinaturas
- **AUDITOR**: Acesso somente leitura com logs
- **CONSULTA**: Consulta pública (sem sigilo)

## 🚀 Instalação e Execução

### Pré-requisitos
- Docker
- Docker Compose
- Git

### Passo a Passo

1. **Clone o repositório**
```bash
git clone <repo-url> pdgas
cd pdgas
```

2. **Configure as variáveis de ambiente**
```bash
cp .env.example .env
```

3. **Inicie os containers**
```bash
docker compose up -d
```

4. **Instale as dependências do backend**
```bash
docker compose exec app composer install
```

5. **Gere a chave da aplicação**
```bash
docker compose exec app php artisan key:generate
```

6. **Execute as migrations**
```bash
docker compose exec app php artisan migrate
```

7. **Execute os seeders**
```bash
docker compose exec app php artisan db:seed
```

8. **Crie o link simbólico do storage**
```bash
docker compose exec app php artisan storage:link
```

9. **Configure o MinIO**
```bash
docker compose exec app php artisan pdgas:setup-minio
```

10. **Instale as dependências do frontend**
```bash
docker compose exec frontend npm install
```

### Acessar o Sistema

- **Frontend**: http://localhost:5173
- **API**: http://localhost:8080/api
- **MinIO Console**: http://localhost:9001

### Credenciais Padrão (após seed)

- **Email**: admin@pdgas.gov.br
- **Senha**: admin123

## 🔧 Comandos Úteis

### Backend (Laravel)

```bash
# Executar migrations
docker compose exec app php artisan migrate

# Executar seeders
docker compose exec app php artisan db:seed

# Limpar cache
docker compose exec app php artisan cache:clear

# Executar testes
docker compose exec app php artisan test

# Gerar dados demo
docker compose exec app php artisan pdgas:seed-demo

# Recalcular hash dos documentos
docker compose exec app php artisan pdgas:recalcular-hash

# Verificar integridade dos documentos
docker compose exec app php artisan pdgas:verificar-integridade

# Worker de filas (manual)
docker compose exec app php artisan queue:work

# Scheduler (manual)
docker compose exec app php artisan schedule:work
```

### Frontend (React)

```bash
# Instalar dependências
docker compose exec frontend npm install

# Executar em desenvolvimento
docker compose exec frontend npm run dev

# Build para produção
docker compose exec frontend npm run build

# Executar testes
docker compose exec frontend npm run test
```

### Docker

```bash
# Ver logs
docker compose logs -f

# Ver logs de um serviço específico
docker compose logs -f app

# Parar todos os serviços
docker compose down

# Parar e remover volumes
docker compose down -v

# Reconstruir imagens
docker compose build --no-cache

# Reiniciar um serviço
docker compose restart app
```

## 📚 Estrutura do Projeto

```
pdgas/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Console/        # Comandos Artisan
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   ├── Middleware/
│   │   │   └── Requests/
│   │   ├── Models/
│   │   ├── Policies/
│   │   ├── Services/       # Lógica de negócio
│   │   ├── Events/
│   │   └── Listeners/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   └── tests/
├── frontend/               # React + TypeScript
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── services/
│   │   ├── hooks/
│   │   ├── types/
│   │   └── utils/
│   └── tests/
├── docker/                 # Configurações Docker
│   └── nginx/
└── docker-compose.yml
```

## 🔒 Segurança

- ✅ Autenticação via JWT (Laravel Sanctum)
- ✅ RBAC completo com Policies
- ✅ Rate limiting em todas as rotas
- ✅ Validação rigorosa de uploads
- ✅ Hash SHA256 em todos os arquivos
- ✅ Controle de sigilo em documentos
- ✅ Auditoria imutável
- ✅ Logs completos de acesso

## 📊 Módulos Principais

### 1. Protocolo
- Criação de protocolos com número único
- Consulta e rastreamento
- Conversão para processo

### 2. Processos Administrativos
- Tipos: sindicância, licitação, contrato, recurso, etc.
- Workflow completo de tramitação
- Timeline de eventos
- Controle de prazos e SLA

### 3. GED (Gestão Eletrônica de Documentos)
- Upload com validação
- Versionamento automático
- Integridade por hash SHA256
- Busca avançada
- Controle de acesso por sigilo

### 4. Assinatura Digital
- Assinatura interna (MVP)
- Carimbo digital em PDF
- Preparado para ICP-Brasil
- Auditoria completa

### 5. Tramitação
- Envio entre unidades
- Recebimento e distribuição
- Despachos
- Devoluções
- Caixa de entrada

### 6. Auditoria
- Logs imutáveis
- Filtros avançados
- Exportação de relatórios
- Trilha LGPD

### 7. Relatórios
- Processos por unidade
- Produtividade
- SLA e vencimentos
- Estatísticas gerenciais

## 🧪 Testes

### Backend
```bash
docker compose exec app php artisan test
docker compose exec app php artisan test --coverage
```

### Frontend
```bash
docker compose exec frontend npm run test
docker compose exec frontend npm run test:coverage
```

## 📖 Documentação da API

Após iniciar o sistema, acesse:
- Swagger UI: http://localhost:8080/api/documentation
- Postman Collection: `/docs/postman/`

### Exemplos de Requisições

#### Login
```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pdgas.gov.br","password":"admin123"}'
```

#### Criar Protocolo
```bash
curl -X POST http://localhost:8080/api/protocolos \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "assunto": "Solicitação de informação",
    "interessado": "João Silva",
    "unidade_destino_id": 1,
    "prioridade": "normal",
    "sigilo": "publico"
  }'
```

#### Consultar Processos
```bash
curl -X GET http://localhost:8080/api/processos \
  -H "Authorization: Bearer {token}"
```

## 🔄 Workflow de Tramitação

1. **Protocolo** → Criado no sistema
2. **Processo** → Gerado a partir do protocolo
3. **Distribuição** → Encaminhado para unidade
4. **Análise** → Servidor analisa e despacha
5. **Tramitação** → Movimenta entre unidades
6. **Assinatura** → Chefia assina documentos
7. **Conclusão** → Processo finalizado
8. **Arquivamento** → Arquivado com preservação

## 🛠️ Manutenção

### Backup

```bash
# Backup do banco de dados
docker compose exec postgres pg_dump -U pdgas pdgas > backup_$(date +%Y%m%d).sql

# Backup dos documentos (MinIO)
docker compose exec minio mc mirror minio/pdgas-documents /backup/documents
```

### Logs

```bash
# Logs da aplicação
docker compose logs -f app

# Logs do worker
docker compose logs -f worker

# Logs do nginx
docker compose logs -f nginx
```

## 📝 Licença

Este projeto é proprietário e confidencial.

## 👥 Equipe

Desenvolvido para atender padrões governamentais brasileiros (Prodesp-like).

## 🚧 Roadmap

- [ ] Integração com gov.br
- [ ] Assinatura ICP-Brasil (A1/A3)
- [ ] OCR em documentos
- [ ] Busca full-text
- [ ] QR Code em documentos
- [ ] Painel BI
- [ ] Exportação em lote
- [ ] Mobile app (React Native)

## 📞 Suporte

Para questões técnicas, consulte a documentação completa em `/docs`.
