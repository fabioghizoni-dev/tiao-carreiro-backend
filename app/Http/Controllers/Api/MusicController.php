<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Music;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Controller para gerenciar as músicas.
 */
class MusicController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/musics",
     *     summary="Lista as músicas (Top 5 e outras)",
     *     tags={"Músicas"},
     *     @OA\Parameter(name="page", in="query", description="Número da página para as outras músicas", @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de músicas",
     *         @OA\JsonContent(ref="#/components/schemas/MusicListResponse")
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        // Define a quantidade de itens por página, com um padrão de 15.
        $perPage = $request->get('per_page', 15);
        // Obtém a página atual da requisição.
        $page = $request->get('page', 1);

        // Busca as 5 músicas mais vistas para o Top 5.
        $top5 = Music::approved()
            ->orderByViews()
            ->limit(5)
            ->get()
            ->map(function ($music, $index) {
                // Formata os dados de saída para cada música do Top 5.
                return [
                    'id' => $music->id,
                    'titulo' => $music->titulo,
                    'visualizacoes' => $music->visualizacoes,
                    'formatted_views' => $music->formatted_views,
                    'youtube_id' => $music->youtube_id,
                    'youtube_url' => $music->youtube_url,
                    'thumb' => $music->thumb,
                    'rank' => $index + 1, // Adiciona o ranking (1 a 5)
                    'created_at' => $music->created_at,
                    'updated_at' => $music->updated_at,
                ];
            });

        // Busca todas as músicas aprovadas para paginar a partir da 6ª.
        $allMusics = Music::approved()->orderByViews()->get();
        // Pega as músicas a partir da 6ª posição.
        $others = $allMusics->slice(5);
        // Cria uma instância de paginação manual para as outras músicas.
        $paginatedOthers = new LengthAwarePaginator(
            $others->forPage($page, $perPage), // Itens da página atual
            $others->count(), // Total de itens
            $perPage, // Itens por página
            $page, // Página atual
            ['path' => $request->url(), 'query' => $request->query()] // URL base para os links de paginação
        );

        // Retorna a resposta JSON com o Top 5 e as outras músicas paginadas.
        return response()->json([
            'success' => true,
            'data' => [
                'top5' => $top5,
                'others' => $paginatedOthers
            ]
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/musics/{id}",
     *     summary="Exibe detalhes de uma música",
     *     tags={"Músicas"},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Detalhes da música",
     *         @OA\JsonContent(ref="#/components/schemas/Music")
     *     ),
     *     @OA\Response(response=404, description="Música não encontrada")
     * )
     */
    public function show(Music $music): JsonResponse
    {
        // Verifica se a música está aprovada antes de exibi-la.
        if (!$music->approved) {
            return response()->json([
                'success' => false,
                'message' => 'Música não encontrada'
            ], 404);
        }

        // Retorna os detalhes da música.
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $music->id,
                'titulo' => $music->titulo,
                'visualizacoes' => $music->visualizacoes,
                'formatted_views' => $music->formatted_views,
                'youtube_id' => $music->youtube_id,
                'youtube_url' => $music->youtube_url,
                'thumb' => $music->thumb,
                'created_at' => $music->created_at,
                'updated_at' => $music->updated_at,
            ]
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/admin/musics",
     *     summary="Cria uma nova música (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreMusicRequest")
     *     ),
     *     @OA\Response(response=201, description="Música criada com sucesso"),
     *     @OA\Response(response=422, description="Erro de validação")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        // Valida os dados da requisição.
        $request->validate([
            'titulo' => 'required|string|max:255',
            'visualizacoes' => 'required|integer|min:0',
            'youtube_id' => 'required|string|max:255',
            'thumb' => 'required|url',
        ]);

        // Cria a música com os dados validados e a define como aprovada.
        $music = Music::create([
            'titulo' => $request->titulo,
            'visualizacoes' => $request->visualizacoes,
            'youtube_id' => $request->youtube_id,
            'thumb' => $request->thumb,
            'approved' => true,
        ]);

        // Retorna uma resposta de sucesso com os dados da música criada.
        return response()->json([
            'success' => true,
            'message' => 'Música criada com sucesso',
            'data' => $music
        ], 201);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/musics/{id}",
     *     summary="Atualiza uma música (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/UpdateMusicRequest")
     *     ),
     *     @OA\Response(response=200, description="Música atualizada com sucesso"),
     *     @OA\Response(response=422, description="Erro de validação")
     * )
     */
    public function update(Request $request, Music $music): JsonResponse
    {
        // Valida os dados da requisição (campos são opcionais).
        $request->validate([
            'titulo' => 'sometimes|string|max:255',
            'visualizacoes' => 'sometimes|integer|min:0',
            'youtube_id' => 'sometimes|string|max:255',
            'thumb' => 'sometimes|url',
        ]);

        // Atualiza a música apenas com os campos presentes na requisição.
        $music->update($request->only([
            'titulo', 'visualizacoes', 'youtube_id', 'thumb'
        ]));

        // Retorna uma resposta de sucesso com os dados da música atualizada.
        return response()->json([
            'success' => true,
            'message' => 'Música atualizada com sucesso',
            'data' => $music
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/musics/{id}",
     *     summary="Remove uma música (Admin)",
     *     tags={"Admin"},
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Música removida com sucesso")
     * )
     */
    public function destroy(Music $music): JsonResponse
    {
        // Remove a música do banco de dados.
        $music->delete();

        // Retorna uma resposta de sucesso.
        return response()->json([
            'success' => true,
            'message' => 'Música removida com sucesso'
        ]);
    }
}

