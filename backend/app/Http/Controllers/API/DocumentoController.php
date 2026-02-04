<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Services\DocumentoService;
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function __construct(
        protected DocumentoService $documentoService
    ) {}

    public function index(Request $request)
    {
        $query = Documento::with([
            'documentoTipo',
            'orgao',
            'unidade',
            'userCriacao',
            'arquivoAtual'
        ])->where('orgao_id', $request->user()->orgao_id);

        // Filtros
        if ($request->filled('processo_id')) {
            $query->where('processo_id', $request->processo_id);
        }

        if ($request->filled('titulo')) {
            $query->where('titulo', 'like', "%{$request->titulo}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('sigilo')) {
            $query->where('sigilo', $request->sigilo);
        }

        $documentos = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($documentos);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'processo_id' => 'nullable|exists:processos,id',
            'protocolo_id' => 'nullable|exists:protocolos,id',
            'documento_tipo_id' => 'required|exists:documentos_tipos,id',
            'unidade_id' => 'required|exists:unidades,id',
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'sigilo' => 'required|in:publico,restrito,secreto',
            'arquivo' => 'required|file|max:102400', // 100MB
            'tags' => 'nullable|array',
        ]);

        $documento = $this->documentoService->upload($request->file('arquivo'), array_merge($validated, [
            'orgao_id' => $request->user()->orgao_id,
        ]));

        return response()->json($documento, 201);
    }

    public function show(Documento $documento)
    {
        $this->authorize('view', $documento);

        return response()->json($documento->load([
            'documentoTipo',
            'orgao',
            'unidade',
            'userCriacao',
            'processo',
            'protocolo',
            'arquivoAtual',
            'arquivos',
            'versoes.user',
            'assinaturas.user',
            'assinaturasPendentes.user',
        ]));
    }

    public function download(Documento $documento)
    {
        $this->authorize('view', $documento);

        $downloadData = $this->documentoService->download($documento);

        return response()->json($downloadData);
    }

    public function novaVersao(Request $request, Documento $documento)
    {
        $this->authorize('update', $documento);

        $validated = $request->validate([
            'arquivo' => 'required|file|max:102400',
            'motivo' => 'required|string|max:500',
        ]);

        $arquivo = $this->documentoService->novaVersao(
            $documento,
            $request->file('arquivo'),
            $validated['motivo']
        );

        return response()->json([
            'message' => 'Nova versão criada com sucesso',
            'arquivo' => $arquivo,
        ]);
    }

    public function verificarIntegridade(Documento $documento)
    {
        $this->authorize('view', $documento);

        $resultados = $this->documentoService->verificarIntegridade($documento);

        return response()->json([
            'documento_id' => $documento->id,
            'titulo' => $documento->titulo,
            'resultados' => $resultados,
        ]);
    }
}
