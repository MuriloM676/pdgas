#!/bin/bash

echo "🔍 Testando API do PDGAS..."
echo ""

echo "1️⃣ Testando endpoint /api/login"
echo "---"
RESPONSE=$(curl -s -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"admin@pdgas.gov.br","password":"admin123"}')

if command -v jq &> /dev/null; then
    echo "$RESPONSE" | jq '.'
else
    echo "$RESPONSE"
fi
echo ""

# Extrai o token da resposta
TOKEN=$(echo "$RESPONSE" | grep -o '"token":"[^"]*"' | cut -d'"' -f4)

if [ -n "$TOKEN" ] && [ "$TOKEN" != "null" ]; then
    echo "✅ Login bem-sucedido! Token: ${TOKEN:0:20}..."
    echo ""
    
    echo "2️⃣ Testando endpoint /api/me com token"
    echo "---"
    curl -s -X GET http://localhost:8080/api/me \
      -H "Authorization: Bearer $TOKEN" \
      -H "Accept: application/json" | jq '.' 2>/dev/null
else
    echo "❌ Falha no login"
fi
