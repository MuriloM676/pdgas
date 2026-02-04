# Exemplos de Requisições cURL - PDGAS

## Autenticação

### Login
```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@pdgas.gov.br",
    "password": "admin123"
  }'
```

**Resposta:**
```json
{
  "message": "Login realizado com sucesso",
  "user": { ... },
  "token": "1|abc123..."
}
```

### Obter Usuário Autenticado
```bash
curl -X GET http://localhost:8080/api/me \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Logout
```bash
curl -X POST http://localhost:8080/api/logout \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

---

## Protocolos

### Listar Protocolos
```bash
curl -X GET "http://localhost:8080/api/protocolos?page=1" \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Criar Protocolo
```bash
curl -X POST http://localhost:8080/api/protocolos \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "unidade_origem_id": 1,
    "unidade_destino_id": 2,
    "tipo": "entrada",
    "assunto": "Solicitação de informação sobre licitação",
    "interessado": "João da Silva",
    "cpf_cnpj_interessado": "123.456.789-00",
    "prioridade": "normal",
    "sigilo": "publico",
    "observacoes": "Conforme solicitado pelo interessado"
  }'
```

### Visualizar Protocolo
```bash
curl -X GET http://localhost:8080/api/protocolos/1 \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Converter Protocolo em Processo
```bash
curl -X POST http://localhost:8080/api/protocolos/1/converter-processo \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "tipo": "licitacao",
    "dias_prazo": 30
  }'
```

---

## Processos

### Listar Processos
```bash
curl -X GET "http://localhost:8080/api/processos?status=aberto" \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Criar Processo
```bash
curl -X POST http://localhost:8080/api/processos \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "unidade_atual_id": 2,
    "tipo": "sindicancia",
    "assunto": "Apuração de irregularidade administrativa",
    "prioridade": "urgente",
    "sigilo": "restrito",
    "dias_prazo": 60
  }'
```

### Visualizar Processo
```bash
curl -X GET http://localhost:8080/api/processos/1 \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Tramitar Processo
```bash
curl -X POST http://localhost:8080/api/processos/1/tramitar \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "unidade_destino_id": 3,
    "despacho": "Encaminho para análise do departamento jurídico",
    "urgente": false
  }'
```

### Receber Processo
```bash
curl -X POST http://localhost:8080/api/processos/1/receber/1 \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Concluir Processo
```bash
curl -X POST http://localhost:8080/api/processos/1/concluir \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "observacoes": "Processo concluído após análise completa"
  }'
```

---

## Documentos

### Listar Documentos
```bash
curl -X GET "http://localhost:8080/api/documentos?processo_id=1" \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Upload de Documento
```bash
curl -X POST http://localhost:8080/api/documentos \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -F "processo_id=1" \
  -F "documento_tipo_id=1" \
  -F "unidade_id=2" \
  -F "titulo=Parecer Jurídico nº 001/2024" \
  -F "descricao=Parecer sobre legalidade do processo" \
  -F "sigilo=restrito" \
  -F "arquivo=@/caminho/para/arquivo.pdf"
```

### Visualizar Documento
```bash
curl -X GET http://localhost:8080/api/documentos/1 \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Download de Documento
```bash
curl -X GET http://localhost:8080/api/documentos/1/download \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Nova Versão do Documento
```bash
curl -X POST http://localhost:8080/api/documentos/1/nova-versao \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -F "motivo=Correção de dados" \
  -F "arquivo=@/caminho/para/arquivo_v2.pdf"
```

### Verificar Integridade do Documento
```bash
curl -X GET http://localhost:8080/api/documentos/1/verificar-integridade \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

---

## Assinaturas

### Assinar Documento
```bash
curl -X POST http://localhost:8080/api/documentos/1/assinar \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "senha": "admin123",
    "justificativa": "Aprovado conforme análise técnica"
  }'
```

### Solicitar Assinatura
```bash
curl -X POST http://localhost:8080/api/documentos/1/solicitar-assinatura \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "assinantes": [
      {
        "user_id": 4,
        "ordem": 1,
        "obrigatoria": true,
        "data_limite": "2024-03-31",
        "observacoes": "Assinatura da chefia"
      }
    ]
  }'
```

### Listar Assinaturas Pendentes
```bash
curl -X GET http://localhost:8080/api/assinaturas/pendentes \
  -H "Authorization: Bearer {SEU_TOKEN}"
```

### Rejeitar Assinatura
```bash
curl -X POST http://localhost:8080/api/assinaturas-pendentes/1/rejeitar \
  -H "Authorization: Bearer {SEU_TOKEN}" \
  -H "Content-Type: application/json" \
  -d '{
    "justificativa": "Documento precisa de correções antes da assinatura"
  }'
```

---

## Dicas

### Salvar Token em Variável
```bash
export TOKEN=$(curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@pdgas.gov.br","password":"admin123"}' \
  | jq -r '.token')

echo $TOKEN
```

### Usar Token nas Requisições
```bash
curl -X GET http://localhost:8080/api/me \
  -H "Authorization: Bearer $TOKEN"
```

### Formatar Resposta JSON
```bash
curl -X GET http://localhost:8080/api/processos \
  -H "Authorization: Bearer $TOKEN" \
  | jq '.'
```

### Salvar Resposta em Arquivo
```bash
curl -X GET http://localhost:8080/api/processos/1 \
  -H "Authorization: Bearer $TOKEN" \
  -o processo.json
```

---

## Notas

- Substitua `{SEU_TOKEN}` pelo token recebido no login
- Substitua `/caminho/para/arquivo.pdf` pelo caminho real do arquivo
- Use `jq` para formatar JSON: `sudo apt install jq`
- Todas as rotas (exceto `/login`) requerem autenticação
- Rate limit padrão: 60 requisições por minuto
