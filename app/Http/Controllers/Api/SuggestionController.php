<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

/**
 * Controller para gerenciar as sugestões de músicas.
 */
class SuggestionController extends Controller
{
    /**
     * Serviço para interagir com a API do YouTube.
     *
     * @var YouTubeService
     */
    protected $youtubeService;

    /**
     * Injeta o serviço do YouTube no controller via construtor.
     *
     * @param YouTubeService $youtubeService
     */
    public function __construct(YouTubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
    }

    /**
     * @OA\Get(
     *     path="/api/admin/suggestions",
     *     summary="Lista todas as sugestões (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="status", in="query", description="Filtra por status (pending, approved, rejected)", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="Lista de sugestões paginada")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        // Obtém o status e a paginação da requisição.
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        // Cria a query base para buscar sugestões, ordenando pelas mais recentes.
        $query = Suggestion::query()->orderBy('created_at', 'desc');

        // Filtra por status se ele for fornecido na requisição.
        if ($status) {
            $query->where('status', $status);
        }

        // Pagina os resultados.
        $suggestions = $query->paginate($perPage);

        // Retorna as sugestões paginadas.
        return response()->json([
            'success' => true,
            'data' => $suggestions
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/suggestions",
     *     summary="Cria uma nova sugestão de música",
     *     tags={"Sugestões"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreSuggestionRequest")
     *     ),
     *     @OA\Response(response=201, description="Sugestão enviada com sucesso"),
     *     @OA\Response(response=422, description="URL inválida ou vídeo já sugerido")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        // Valida a URL fornecida.
        $request->validate([
            'url' => 'required|url'
        ]);

        try {
            $url = $request->url;

            // Verifica se a URL é um link válido do YouTube.
            if (!$this->youtubeService->isValidYouTubeUrl($url)) {
                return response()->json([
                    'success' => false,
                    'message' => 'URL do YouTube inválida'
                ], 422);
            }

            // Extrai o ID do vídeo da URL para verificação.
            $videoId = $this->youtubeService->extractVideoId($url);

            // Verifica se já existe uma sugestão para o mesmo vídeo.
            $existingSuggestion = Suggestion::where('youtube_id', $videoId)->first();
            if ($existingSuggestion) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este vídeo já foi sugerido anteriormente'
                ], 422);
            }

            // Busca as informações do vídeo (título, views) usando o serviço do YouTube.
            $videoInfo = $this->youtubeService->getVideoInfo($videoId);

            // Cria a sugestão no banco de dados com o status inicial 'pending'.
            $suggestion = Suggestion::create([
                'titulo' => $videoInfo['titulo'],
                'visualizacoes' => $videoInfo['visualizacoes'],
                'youtube_id' => $videoInfo['youtube_id'],
                'thumb' => $videoInfo['thumb'],
                'youtube_url' => $url,
                'status' => 'pending'
            ]);

            // Retorna uma resposta de sucesso.
            return response()->json([
                'success' => true,
                'message' => 'Sugestão enviada com sucesso! Aguarde a aprovação.',
                'data' => $suggestion
            ], 201);

        } catch (Exception $e) {
            // Em caso de erro (ex: falha ao buscar dados do vídeo), retorna uma mensagem de erro genérica.
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/admin/suggestions/{id}",
     *     summary="Exibe detalhes de uma sugestão (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Detalhes da sugestão")
     * )
     */
    public function show(Suggestion $suggestion): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $suggestion
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/suggestions/{id}/approve",
     *     summary="Aprova uma sugestão (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Sugestão aprovada"),
     *     @OA\Response(response=422, description="Sugestão já processada")
     * )
     */
    public function approve(Suggestion $suggestion): JsonResponse
    {
        // Verifica se a sugestão ainda está com o status 'pending'.
        if ($suggestion->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Esta sugestão já foi processada'
            ], 422);
        }

        try {
            // Delega a lógica de aprovação para o model da sugestão.
            $suggestion->approve();

            return response()->json([
                'success' => true,
                'message' => 'Sugestão aprovada com sucesso'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao aprovar sugestão: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Put(
     *     path="/api/admin/suggestions/{id}/reject",
     *     summary="Rejeita uma sugestão (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         @OA\JsonContent(ref="#/components/schemas/RejectSuggestionRequest")
     *     ),
     *     @OA\Response(response=200, description="Sugestão rejeitada"),
     *     @OA\Response(response=422, description="Sugestão já processada")
     * )
     */
    public function reject(Request $request, Suggestion $suggestion): JsonResponse
    {
        // Verifica se a sugestão ainda está pendente.
        if ($suggestion->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Esta sugestão já foi processada'
            ], 422);
        }

        // Valida o motivo da rejeição (opcional).
        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        // Rejeita a sugestão com o motivo fornecido.
        $suggestion->reject($request->reason);

        return response()->json([
            'success' => true,
            'message' => 'Sugestão rejeitada'
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/suggestions/{id}",
     *     summary="Remove uma sugestão (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Sugestão removida")
     * )
     */
    public function destroy(Suggestion $suggestion): JsonResponse
    {
        // Remove a sugestão do banco de dados.
        $suggestion->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sugestão removida com sucesso'
        ]);
    }
}

