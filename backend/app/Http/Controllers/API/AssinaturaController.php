<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\AssinaturaPendente;
use App\Services\AssinaturaService;
use Illuminate\Http\Request;

class AssinaturaController extends Controller
{
    public function __construct(
        protected AssinaturaService $assinaturaService
    ) {}

    public function assinar(Request $request, Documento $documento)
    {
        $this->authorize('assinar', $documento);

        $validated = $request->validate([
            'senha' => 'required|string',
            'justificativa' => 'nullable|string|max:500',
        ]);

        try {
            $assinatura = $this->assinaturaService->assinar(
                $documento,
                $validated['senha'],
                $validated['justificativa'] ?? null
            );

            return response()->json([
                'message' => 'Documento assinado com sucesso',
                'assinatura' => $assinatura,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function solicitarAssinatura(Request $request, Documento $documento)
    {
        $this->authorize('update', $documento);

        $validated = $request->validate([
            'assinantes' => 'required|array|min:1',
            'assinantes.*.user_id' => 'required|exists:users,id',
            'assinantes.*.ordem' => 'nullable|integer',
            'assinantes.*.obrigatoria' => 'nullable|boolean',
            'assinantes.*.data_limite' => 'nullable|date',
            'assinantes.*.observacoes' => 'nullable|string',
        ]);

        $this->assinaturaService->solicitarAssinatura($documento, $validated['assinantes']);

        return response()->json([
            'message' => 'Assinaturas solicitadas com sucesso',
        ]);
    }

    public function pendentes(Request $request)
    {
        $pendentes = AssinaturaPendente::with(['documento.arquivoAtual', 'documento.processo'])
            ->where('user_id', $request->user()->id)
            ->where('status', 'pendente')
            ->orderBy('data_limite')
            ->get();

        return response()->json($pendentes);
    }

    public function rejeitar(Request $request, AssinaturaPendente $pendente)
    {
        if ($pendente->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'justificativa' => 'required|string|max:1000',
        ]);

        $this->assinaturaService->rejeitarAssinatura($pendente, $validated['justificativa']);

        return response()->json([
            'message' => 'Assinatura rejeitada',
        ]);
    }
}
