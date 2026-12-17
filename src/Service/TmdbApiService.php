<?php

namespace App\Service;

class TmdbApiService
{
    private $TMDBApiKey;
    private $TMDBToken;

    public function __construct()
    {
        $this->TMDBApiKey = $_ENV['API_TMDB'];
    }
    /**
     * @return array
     */
    public function search(string $term)
    {
        $ch = curl_init();

        // Endpoint
        $endpoint = "https://api.themoviedb.org/3/search/movie?api_key=" . $this->TMDBApiKey . "&query=" . urlencode($term) . "&language=fr";

        // Option curl
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->TMDBToken,
                "accept: application/json",
            ],
        ]);

        $resultat_curl = curl_exec($ch);

        // 2. On transforme le résultat de cURL en un objet JSON utilisable
        $json = json_decode($resultat_curl);

        return $json;
    }

    public function discover()
    {
        $ch = curl_init();

        // Endpoint
        $endpoint = "https://api.themoviedb.org/3/discover/movie?api_key=" . $this->TMDBApiKey . "&include_adult=false&include_video=false&language=en-US&page=1&sort_by=popularity.desc";

        // Option curl
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->TMDBToken,
                "accept: application/json",
            ],
        ]);

        $resultat_curl = curl_exec($ch);

        // 2. On transforme le résultat de cURL en un objet JSON utilisable
        $json = json_decode($resultat_curl);

        return $json;
    }
    public function searchById(int $id): \stdClass
    {
        $ch = curl_init();

        // Endpoint
        $endpoint = "https://api.themoviedb.org/3/movie/" . $id . "?api_key=" . $this->TMDBApiKey . "&language=fr";

        // Option curl
        curl_setopt_array($ch, [
            CURLOPT_URL => $endpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $this->TMDBToken,
                "accept: application/json",
            ],
        ]);

        $resultat_curl = curl_exec($ch);
        if ($resultat_curl === false) {
            $error = curl_error($ch);
            curl_close($ch);

            throw new \RuntimeException('TMDB request failed: ' . $error);
        }

        $statusCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if ($statusCode >= 400) {
            throw new \RuntimeException('TMDB returned HTTP status ' . $statusCode);
        }

        $movie = json_decode($resultat_curl, false, 512, JSON_THROW_ON_ERROR);
        if (!$movie instanceof \stdClass) {
            throw new \UnexpectedValueException('TMDB returned an invalid movie response.');
        }

        return $movie;
    }
}