# 🚀 Setup Rápido - PDGAS

## Pré-requisitos

- Docker e Docker Compose instalados
- Git
- Portas disponíveis: 5173, 8080, 5432, 6379, 9000, 9001

## Passos de Instalação

### 1. Clone o repositório (se aplicável)
```bash
cd /home/muril/pdgas
```

### 2. Configure as variáveis de ambiente

**Backend:**
```bash
cd backend
cp .env.example .env
```

Edite o `.env` se necessário. As configurações padrão já funcionam com Docker.

### 3. Inicie os containers
```bash
cd ..
docker compose up -d
```

Aguarde todos os containers iniciarem (pode levar alguns minutos na primeira vez).

### 4. Instale as dependências do backend
```bash
docker compose exec app composer install
```

### 5. Gere a chave da aplicação
```bash
docker compose exec app php artisan key:generate
```

### 6. Execute as migrations
```bash
docker compose exec app php artisan migrate
```

### 7. Execute os seeders
```bash
docker compose exec app php artisan db:seed
```

### 8. Configure o MinIO
```bash
docker compose exec app php artisan pdgas:setup-minio
```

### 9. Crie o link do storage
```bash
docker compose exec app php artisan storage:link
```

### 10. Instale as dependências do frontend
```bash
docker compose exec frontend npm install
```

## ✅ Pronto!

Acesse as URLs:

- **Frontend:** http://localhost:5173
- **API:** http://localhost:8080/api
- **MinIO Console:** http://localhost:9001

## 🔐 Credenciais de Teste

### Usuários do Sistema

| Perfil | E-mail | Senha | Permissões |
|--------|--------|-------|------------|
| Admin Geral | admin@pdgas.gov.br | admin123 | Todas |
| Protocolo | protocolo@pdgas.gov.br | protocolo123 | Criar protocolos |
| Servidor | joao.silva@pdgas.gov.br | servidor123 | Tramitar processos |
| Chefia | carlos.mendes@pdgas.gov.br | chefia123 | Assinar documentos |

### MinIO
- **Usuário:** minioadmin
- **Senha:** minioadmin

## 🧪 Teste a Instalação

### Teste 1: Login
```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pdgas.gov.br","password":"admin123"}'
```

Deve retornar um token de autenticação.

### Teste 2: Criar Protocolo

Primeiro, salve o token:
```bash
export TOKEN="cole_o_token_aqui"
```

Depois, crie um protocolo:
```bash
curl -X POST http://localhost:8080/api/protocolos \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "unidade_origem_id": 2,
    "unidade_destino_id": 3,
    "tipo": "entrada",
    "assunto": "Teste de protocolo",
    "interessado": "Teste",
    "prioridade": "normal",
    "sigilo": "publico"
  }'
```

### Teste 3: Verificar Integridade
```bash
docker compose exec app php artisan pdgas:verificar-integridade
```

## 📋 Comandos Úteis

### Ver logs
```bash
docker compose logs -f
docker compose logs -f app      # Apenas backend
docker compose logs -f frontend # Apenas frontend
```

### Reiniciar serviços
```bash
docker compose restart app
docker compose restart worker
```

### Parar todos os serviços
```bash
docker compose down
```

### Parar e remover volumes (CUIDADO: apaga dados!)
```bash
docker compose down -v
```

### Acessar o container do backend
```bash
docker compose exec app sh
```

### Executar comandos artisan
```bash
docker compose exec app php artisan <comando>
```

### Limpar cache
```bash
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear
```

## 🐛 Troubleshooting

### Erro: "Port already in use"
Alguma porta está sendo usada. Identifique qual:
```bash
sudo lsof -i :5173  # Frontend
sudo lsof -i :8080  # Backend
sudo lsof -i :5432  # PostgreSQL
```

Mate o processo ou altere a porta no `docker-compose.yml`.

### Erro: "Permission denied" no storage
```bash
docker compose exec app chmod -R 775 storage
docker compose exec app chown -R www-data:www-data storage
```

### Erro: "Connection refused" ao PostgreSQL
Aguarde o PostgreSQL inicializar completamente:
```bash
docker compose logs postgres
```

Depois execute:
```bash
docker compose restart app
```

### Erro: MinIO não cria bucket
Execute manualmente:
```bash
docker compose exec app php artisan pdgas:setup-minio
```

### Frontend não carrega
Limpe o cache do navegador e verifique:
```bash
docker compose logs frontend
```

### Migrations com erro
Recrie o banco:
```bash
docker compose exec app php artisan migrate:fresh --seed
```

**⚠️ ATENÇÃO: Isso apaga todos os dados!**

## 📊 Status dos Serviços

Verifique se todos estão "healthy":
```bash
docker compose ps
```

Deve mostrar:
```
NAME                  STATUS
pdgas_app            Up (healthy)
pdgas_postgres       Up (healthy)
pdgas_redis          Up (healthy)
pdgas_minio          Up (healthy)
pdgas_nginx          Up
pdgas_worker         Up
pdgas_scheduler      Up
pdgas_frontend       Up
```

## 🎯 Próximos Passos

1. Faça login no sistema pelo frontend
2. Crie um protocolo
3. Converta em processo
4. Anexe documentos
5. Teste a assinatura
6. Consulte os logs de auditoria

## 📚 Documentação Adicional

- [README.md](README.md) - Documentação completa
- [CHECKLIST-HOMOLOGACAO.md](CHECKLIST-HOMOLOGACAO.md) - Lista de verificação
- [docs/CURL-EXAMPLES.md](docs/CURL-EXAMPLES.md) - Exemplos de API

## 💡 Dicas

- Use **Postman** ou **Insomnia** para testar a API
- Consulte os logs de auditoria no banco: `select * from auditoria_logs;`
- O worker processa filas em background (ex: geração de PDF)
- O scheduler executa tarefas agendadas (ex: verificação de prazos)

## 🆘 Suporte

Se encontrar problemas:
1. Verifique os logs: `docker compose logs -f`
2. Consulte o troubleshooting acima
3. Verifique se todas as portas estão livres
4. Certifique-se que o Docker está atualizado

---

**Desenvolvido para atender padrões governamentais brasileiros** 🇧🇷
