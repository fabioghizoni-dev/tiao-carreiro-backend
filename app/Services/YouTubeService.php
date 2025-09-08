<?php

namespace App\Services;

use Exception;

/**
 * Serviço para interagir com o YouTube.
 * 
 * Este serviço é responsável por extrair informações de vídeos do YouTube,
 * como ID, título e número de visualizações, diretamente da página do vídeo.
 */
class YouTubeService
{
    /**
     * Extrai o ID do vídeo de uma URL do YouTube.
     * 
     * Utiliza uma série de padrões de regex para cobrir os formatos mais comuns de URL.
     *
     * @param string $url A URL do vídeo do YouTube.
     * @return string|null O ID do vídeo ou null se não for encontrado.
     */
    public function extractVideoId(string $url): ?string
    {
        $patterns = [
            '/youtube\.com\/watch\?v=([^&]+)/', // Formato: youtube.com/watch?v=ID
            '/youtu\.be\/([^?]+)/',            // Formato: youtu.be/ID
            '/youtube\.com\/embed\/([^?]+)/',   // Formato: youtube.com/embed/ID
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Busca informações do vídeo (título, visualizações) fazendo scraping da página do YouTube.
     * 
     * Este método simula um navegador para buscar o conteúdo HTML da página e extrair os dados.
     * ATENÇÃO: Este método é frágil e pode quebrar se o YouTube alterar a estrutura do seu HTML.
     *
     * @param string $videoId O ID do vídeo do YouTube.
     * @return array Um array com título, visualizações, ID e URL da thumbnail.
     * @throws Exception Se ocorrer um erro na requisição ou se os dados não puderem ser extraídos.
     */
    public function getVideoInfo(string $videoId): array
    {
        $url = "https://www.youtube.com/watch?v=" . $videoId;

        // Inicializa o cURL para fazer a requisição HTTP.
        $ch = curl_init();

        // Configura as opções do cURL.
        curl_setopt_array($ch, [
            CURLOPT_URL => $url, // URL a ser acessada.
            CURLOPT_RETURNTRANSFER => true, // Retorna o conteúdo da resposta como string.
            CURLOPT_FOLLOWLOCATION => true, // Segue redirecionamentos.
            CURLOPT_SSL_VERIFYPEER => false, // Desativa a verificação de SSL (não recomendado em produção, mas útil para evitar problemas de certificado).
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36', // Simula um navegador.
            CURLOPT_TIMEOUT => 30, // Tempo máximo para a requisição.
        ]);

        // Executa a requisição.
        $response = curl_exec($ch);

        // Verifica se houve erro no cURL.
        if ($response === false) {
            throw new Exception("Erro ao acessar o YouTube: " . curl_error($ch));
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Verifica se a resposta HTTP foi bem-sucedida.
        if ($httpCode !== 200) {
            throw new Exception("Erro HTTP ao acessar o vídeo: " . $httpCode);
        }

        // Extrai o título da tag <title> do HTML.
        if (!preg_match('/<title>(.+?) - YouTube<\/title>/', $response, $titleMatches)) {
            throw new Exception("Não foi possível encontrar o título do vídeo.");
        }
        $title = html_entity_decode($titleMatches[1], ENT_QUOTES);

        // Tenta extrair o número de visualizações de diferentes padrões no HTML.
        $views = 0;
        if (preg_match('/"viewCount":\s*"(\d+)"/', $response, $viewMatches)) {
            $views = (int)$viewMatches[1];
        } elseif (preg_match('/\"viewCount\"\s*:\s*{.*?\"simpleText\"\s*:\s*\"([\d,\.]+)\"/', $response, $viewMatches)) {
            $views = (int)str_replace(['.', ','], '', $viewMatches[1]);
        }

        if (empty($title)) {
            throw new Exception("Vídeo não encontrado ou indisponível.");
        }

        // Retorna os dados extraídos.
        return [
            'titulo' => $title,
            'visualizacoes' => $views,
            'youtube_id' => $videoId,
            'thumb' => 'https://img.youtube.com/vi/' . $videoId . '/hqdefault.jpg' // Gera a URL da thumbnail padrão de alta qualidade.
        ];
    }

    /**
     * Valida se uma URL pertence ao YouTube, verificando se é possível extrair um ID de vídeo dela.
     *
     * @param string $url A URL a ser validada.
     * @return bool True se a URL for válida, false caso contrário.
     */
    public function isValidYouTubeUrl(string $url): bool
    {
        return $this->extractVideoId($url) !== null;
    }
}

