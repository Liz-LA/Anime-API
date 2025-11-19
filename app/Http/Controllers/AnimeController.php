<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AnimeController extends Controller
{
  public function index()
  {
    // Obtenemos múltiples páginas para tener 200 animes
    $allAnimes = [];

    // Traemos 8 páginas (200 animes: 25 x 8 = 200)
    for ($page = 1; $page <= 8; $page++) {
      $response = Http::get("https://api.jikan.moe/v4/top/anime", [
        'page' => $page,
        'limit' => 25
      ]);

      if ($response->successful()) {
        $data = $response->json();
        $animeList = $data['data'] ?? [];

        foreach ($animeList as $item) {
          $allAnimes[] = [
            'title' => $item['title'],
            'image' => $item['images']['jpg']['large_image_url'] ?? $item['images']['jpg']['image_url'],
            'genres' => array_map(function ($genre) {
              return $genre['name'];
            }, $item['genres']),
            'score' => $item['score'] ?? 'N/A',
            'episodes' => $item['episodes'] ?? '?',
            'synopsis' => $item['synopsis'] ?? 'Sin sinopsis',
            'year' => $item['year'] ?? 'N/A'
          ];
        }
      }

      // Pausa de 1 segundo entre peticiones para evitar rate limit
      sleep(1);
    }

    // Organizamos los animes por categorías (géneros principales)
    $categorias = [
      'Acción' => [],
      'Comedia' => [],
      'Drama' => [],
      'Fantasía' => [],
      'Romance' => [],
      'Ciencia Ficción' => [],
      'Aventura' => [],
      'Misterio' => [],
      'Thriller' => [],
      'Sobrenatural' => [],
      'Deportes' => [],
      'Slice of Life' => [],
      'Otros' => []
    ];

    // Mapeo de géneros en inglés a español
    $genreMap = [
      'Action' => 'Acción',
      'Comedy' => 'Comedia',
      'Drama' => 'Drama',
      'Fantasy' => 'Fantasía',
      'Romance' => 'Romance',
      'Sci-Fi' => 'Ciencia Ficción',
      'Adventure' => 'Aventura',
      'Mystery' => 'Misterio',
      'Thriller' => 'Thriller',
      'Supernatural' => 'Sobrenatural',
      'Sports' => 'Deportes',
      'Slice of Life' => 'Slice of Life'
    ];

    foreach ($allAnimes as $anime) {
      $categorizado = false;

      // Buscamos el primer género que coincida con nuestras categorías
      foreach ($anime['genres'] as $genre) {
        if (isset($genreMap[$genre])) {
          $categorias[$genreMap[$genre]][] = $anime;
          $categorizado = true;
          break;
        }
      }

      // Si no encaja en ninguna categoría específica, va a "Otros"
      if (!$categorizado) {
        $categorias['Otros'][] = $anime;
      }
    }

    // Filtramos categorías vacías
    $categorias = array_filter($categorias, function ($animes) {
      return count($animes) > 0;
    });

    // Contamos el total de animes
    $totalAnimes = count($allAnimes);

    return view('anime.index', compact('categorias', 'totalAnimes'));
  }
}
