<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Protocolo;
use App\Services\ProtocoloService;
use Illuminate\Http\Request;

class ProtocoloController extends Controller
{
    public function __construct(
        protected ProtocoloService $protocoloService
    ) {}

    public function index(Request $request)
    {
        $query = Protocolo::with(['orgao', 'unidadeOrigem', 'unidadeDestino', 'userCriacao'])
            ->where('orgao_id', $request->user()->orgao_id);

        // Filtros
        if ($request->filled('numero')) {
            $query->where('numero', 'like', "%{$request->numero}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('unidade_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('unidade_origem_id', $request->unidade_id)
                  ->orWhere('unidade_destino_id', $request->unidade_id);
            });
        }

        if ($request->filled('data_inicio')) {
            $query->whereDate('data_protocolo', '>=', $request->data_inicio);
        }

        if ($request->filled('data_fim')) {
            $query->whereDate('data_protocolo', '<=', $request->data_fim);
        }

        $protocolos = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($protocolos);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'unidade_origem_id' => 'required|exists:unidades,id',
            'unidade_destino_id' => 'required|exists:unidades,id',
            'tipo' => 'required|in:entrada,interno,saida',
            'assunto' => 'required|string|max:1000',
            'interessado' => 'nullable|string|max:255',
            'cpf_cnpj_interessado' => 'nullable|string|max:18',
            'prioridade' => 'required|in:normal,urgente,urgentissimo',
            'sigilo' => 'required|in:publico,restrito,secreto',
            'observacoes' => 'nullable|string',
        ]);

        $protocolo = $this->protocoloService->criar(array_merge($validated, [
            'orgao_id' => $request->user()->orgao_id,
            'user_criacao_id' => $request->user()->id,
        ]));

        return response()->json($protocolo->load(['orgao', 'unidadeOrigem', 'unidadeDestino']), 201);
    }

    public function show(Protocolo $protocolo)
    {
        $this->authorize('view', $protocolo);

        return response()->json($protocolo->load([
            'orgao',
            'unidadeOrigem',
            'unidadeDestino',
            'userCriacao',
            'processo',
            'documentos',
        ]));
    }

    public function update(Request $request, Protocolo $protocolo)
    {
        $this->authorize('update', $protocolo);

        $validated = $request->validate([
            'assunto' => 'sometimes|string|max:1000',
            'interessado' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string',
            'status' => 'sometimes|in:aberto,em_analise,concluido,cancelado',
        ]);

        $protocolo->update($validated);

        return response()->json($protocolo);
    }

    public function converterProcesso(Request $request, Protocolo $protocolo)
    {
        $this->authorize('update', $protocolo);

        $validated = $request->validate([
            'tipo' => 'required|string|max:100',
            'assunto' => 'sometimes|string|max:1000',
            'dias_prazo' => 'nullable|integer',
        ]);

        $processo = $this->protocoloService->converterParaProcesso($protocolo, $validated);

        return response()->json([
            'message' => 'Protocolo convertido em processo com sucesso',
            'processo' => $processo,
        ]);
    }
}
