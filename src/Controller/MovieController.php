<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\TmdbApiService;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'app_movie_index')]
    public function index(): Response
    {
        $tmdb = new TmdbApiService();

        $discover = $tmdb->discover();

        
        return $this->render('movie/index.html.twig', [
            'datas' => $discover->results
        ]);
    }

    #[Route('/movie/{id}', name: 'app_movie_show',  methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        $tmdb = new TmdbApiService();

        $search = $tmdb->searchById($id);

        return $this->render('movie/index.html.twig', [
            'datas' => $search->results
        ]);
    }

    #[Route('/search-movie/{query}', name: 'app_movie_search', methods: ['GET'])]
    public function searchTMDB(string $query): Response
    {
        $tmdb = new TmdbApiService();

        $search = $tmdb->search($query);

        return $this->render('movie/index.html.twig', [
            'datas' => $search->results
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
}