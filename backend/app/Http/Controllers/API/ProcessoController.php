<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Processo;
use App\Services\ProcessoService;
use Illuminate\Http\Request;

class ProcessoController extends Controller
{
    public function __construct(
        protected ProcessoService $processoService
    ) {}

    public function index(Request $request)
    {
        $query = Processo::with([
            'orgao',
            'unidadeAtual',
            'userResponsavel',
            'protocolo'
        ])->where('orgao_id', $request->user()->orgao_id);

        // Filtros
        if ($request->filled('numero')) {
            $query->where('numero', 'like', "%{$request->numero}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('unidade_id')) {
            $query->where('unidade_atual_id', $request->unidade_id);
        }

        if ($request->filled('user_id')) {
            $query->where('user_responsavel_id', $request->user_id);
        }

        if ($request->filled('prazo_vencido')) {
            $query->where('prazo_vencido', $request->boolean('prazo_vencido'));
        }

        $processos = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($processos);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'protocolo_id' => 'nullable|exists:protocolos,id',
            'unidade_atual_id' => 'required|exists:unidades,id',
            'tipo' => 'required|string|max:100',
            'assunto' => 'required|string|max:1000',
            'prioridade' => 'required|in:normal,urgente,urgentissimo',
            'sigilo' => 'required|in:publico,restrito,secreto',
            'dias_prazo' => 'nullable|integer',
            'observacoes' => 'nullable|string',
        ]);

        $processo = $this->processoService->criar(array_merge($validated, [
            'orgao_id' => $request->user()->orgao_id,
            'unidade_criacao_id' => $validated['unidade_atual_id'],
            'user_criacao_id' => $request->user()->id,
        ]));

        return response()->json($processo, 201);
    }

    public function show(Processo $processo)
    {
        $this->authorize('view', $processo);

        return response()->json($processo->load([
            'orgao',
            'unidadeAtual',
            'unidadeCriacao',
            'userCriacao',
            'userResponsavel',
            'protocolo',
            'partes',
            'movimentacoes.unidadeOrigem',
            'movimentacoes.unidadeDestino',
            'movimentacoes.userOrigem',
            'despachos.user',
            'eventos.user',
            'documentos.arquivoAtual',
        ]));
    }

    public function update(Request $request, Processo $processo)
    {
        $this->authorize('update', $processo);

        $validated = $request->validate([
            'assunto' => 'sometimes|string|max:1000',
            'prioridade' => 'sometimes|in:normal,urgente,urgentissimo',
            'user_responsavel_id' => 'nullable|exists:users,id',
            'observacoes' => 'nullable|string',
        ]);

        $processo->update($validated);

        return response()->json($processo);
    }

    public function tramitar(Request $request, Processo $processo)
    {
        $this->authorize('tramitar', $processo);

        $validated = $request->validate([
            'unidade_destino_id' => 'required|exists:unidades,id',
            'user_destino_id' => 'nullable|exists:users,id',
            'despacho' => 'nullable|string',
            'tipo' => 'sometimes|in:tramitacao,devolucao,redistribuicao',
            'urgente' => 'sometimes|boolean',
        ]);

        $movimentacao = $this->processoService->tramitar($processo, $validated);

        return response()->json([
            'message' => 'Processo tramitado com sucesso',
            'movimentacao' => $movimentacao,
        ]);
    }

    public function receber(Request $request, Processo $processo, int $movimentacaoId)
    {
        $this->authorize('receber', $processo);

        $this->processoService->receber($processo, $movimentacaoId);

        return response()->json([
            'message' => 'Processo recebido com sucesso',
        ]);
    }

    public function concluir(Request $request, Processo $processo)
    {
        $this->authorize('concluir', $processo);

        $validated = $request->validate([
            'observacoes' => 'nullable|string',
        ]);

        $this->processoService->concluir($processo, $validated['observacoes'] ?? null);

        return response()->json([
            'message' => 'Processo concluído com sucesso',
        ]);
    }
}
