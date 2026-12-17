<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'app_movie_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'liste des films'
        ]);
    }

    #[Route('/movie/{id}', name: 'app_movie_show',  methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'detail du film',
            'id' => $id
        ]);
    }

    #[Route('/search-movie/{query}', name: 'app_movie_search', methods: ['GET'])]
    public function searchTMDB(string $query): JsonResponse
    {
        return $this->json([
            'message' => 'recherche de film TMDB',
            'query' => $query
        ]);
    }

    #[Route('/movie/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    public function new(): JsonResponse
    {
        return $this->json([
            'message' => 'ajouter un film'
        ]);
    }

    #[Route('/movie/{id}/edit', name: 'app_movie_edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'modifier un film',
            'id' => $id
        ]);
    }

    #[Route('/movie/{id}', name: 'app_movie_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'supprimer un film',
            'id' => $id
        ]);
    }
}
