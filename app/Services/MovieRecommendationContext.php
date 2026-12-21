<?php

namespace App\Services;

use App\Models\Watchlist;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MovieRecommendationContext
{
    public function getForUser(int $userId): array
    {
        // Samo Watchlista trenutno prijavljenog korisnika.
        $watchlists = Watchlist::with(['genres', 'movie_type'])
            ->where('user_id', $userId)
            ->limit(100)
            ->get();

        $myMovies = $watchlists->map(function ($item) {
            return [
                'title' => $item->movie_name,
                'status' => $item->movie_type->name ?? 'Unknown',
                'genres' => $item->genres
                    ->pluck('genre')
                    ->filter()
                    ->values()
                    ->all(),
            ];
        })->values()->all();

        // Pronađi najčešće žanrove iz Watchliste.
        $genreCounts = [];

        foreach ($watchlists as $item) {
            foreach ($item->genres as $genre) {
                $name = strtolower(trim($genre->genre));

                if ($name !== '') {
                    $genreCounts[$name] =
                        ($genreCounts[$name] ?? 0) + 1;
                }
            }
        }

        arsort($genreCounts);

        $topGenres = array_slice(
            array_keys($genreCounts),
            0,
            2
        );

        $myTvmazeIds = $watchlists
            ->pluck('tvmaze_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();

        // Javni naslovi sa TVmaze API-ja za Explore preporuke.
        $exploreMovies = [];

        foreach ($topGenres as $genre) {
            try {
                $response = Http::timeout(10)
                    ->get('https://api.tvmaze.com/search/shows', [
                        'q' => $genre,
                    ]);

                if (!$response->successful()) {
                    continue;
                }

                foreach ($response->json() as $result) {
                    $show = $result['show'] ?? null;

                    if (!$show || empty($show['id'])) {
                        continue;
                    }

                    $tvmazeId = (int) $show['id'];

                    // Ne ponavljaj naslove iz Watchliste.
                    if (in_array($tvmazeId, $myTvmazeIds, true)) {
                        continue;
                    }

                    if (isset($exploreMovies[$tvmazeId])) {
                        continue;
                    }

                    $showGenres = $show['genres'] ?? [];

                    $exploreMovies[$tvmazeId] = [
                        'title' => $show['name'] ?? 'Unknown',
                        'genres' => $showGenres,
                        'source' => 'TVmaze Explore',
                    ];

                    if (count($exploreMovies) >= 20) {
                        break 2;
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Assistant TVmaze context error', [
                    'genre' => $genre,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [
            'watchlist' => $myMovies,
            'explore' => array_values($exploreMovies),
        ];
    }
}
