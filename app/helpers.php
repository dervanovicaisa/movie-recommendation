<?php

use App\Models\MovieGenres;
use Illuminate\Support\Facades\Auth;

/**
 * Finds the genres most similar to the user's preferred genres.
 */
function explore_alike_genre(array $movies): array
{
    $userId = Auth::id();

    if (!$userId || empty($movies)) {
        return [];
    }

    // Get the user's preferred genres.
    $userGenres = MovieGenres::where('user_id', $userId)
        ->pluck('genre')
        ->toArray();

    if (empty($userGenres)) {
        return [];
    }

    $userGenreCounts = array_count_values($userGenres);

    // Count genres for each movie.
    $movieGenres = getSameGenre($movies);

    if (empty($movieGenres)) {
        return [];
    }

    $distances = [];

    foreach ($movieGenres as $genreCounts) {
        $distances[] = [
            'distance' => eucDistanceFormula(
                $genreCounts,
                $userGenreCounts
            ),
            'genres' => $genreCounts
        ];
    }

    // Find the movie with the smallest distance.
    $closestMovie = collect($distances)
        ->sortBy('distance')
        ->first();

    return array_keys($closestMovie['genres'] ?? []);
}


/**
 * Counts how often each genre appears in every movie.
 */
function getSameGenre(array $movies): array
{
    $result = [];

    foreach ($movies as $movie) {
        $genres = $movie['genres'] ?? [];

        if (!is_array($genres)) {
            continue;
        }

        $genres = array_filter($genres, function ($genre) {
            return is_string($genre) && trim($genre) !== '';
        });

        $result[] = array_count_values($genres);
    }

    return $result;
}


/**
 * Calculates the Euclidean distance between two genre arrays.
 */
function eucDistanceFormula(array $a, array $b): float
{
    // Get all unique genres from both arrays.
    $genres = array_unique(array_merge(
        array_keys($a),
        array_keys($b)
    ));

    $sum = 0;

    foreach ($genres as $genre) {
        $x = $a[$genre] ?? 0;
        $y = $b[$genre] ?? 0;

        $sum += ($x - $y) ** 2;
    }

    return sqrt($sum);
}


/**
 * Converts array values into JSON-encoded strings.
 */
function myArrayFunc(array $arr): array
{
    return array_map(function ($value) {
        return json_encode(
            (string) $value,
            JSON_UNESCAPED_UNICODE
        );
    }, $arr);
}