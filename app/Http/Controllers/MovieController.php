<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MovieGenres;
use App\Models\Watchlist;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MovieController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['store', 'destroy', 'index', 'exploreMovie']);
    }

    /**
     * Display the user's watchlist.
     */
    public function index()
    {
        $watchlists = Watchlist::where('user_id', Auth::id())->get();

        return view('site.watchlist', compact('watchlists'));
    }

    /**
     * Store or update a movie in the user's watchlist.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tvmaze_id' => 'required|integer|min:1',
            'movie_type_id' => 'required|exists:movie_types,id',
            'movie_name' => 'required|string|max:255',
            'movie_img_url' => 'nullable|string|max:2048',
            'movie_genre' => 'sometimes|array',
            'movie_genre.*' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid movie data.',
                    'errors' => $validator->errors()
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $watchlist = DB::transaction(function () use ($request) {
            $userId = Auth::id();

            $watchlist = Watchlist::where('user_id', $userId)
                ->where('tvmaze_id', $request->tvmaze_id)
                ->lockForUpdate()
                ->first();

            $legacy = Watchlist::where('user_id', $userId)
                ->whereNull('tvmaze_id')
                ->where('movie_name', $request->movie_name)
                ->where('cover_photo', $request->movie_img_url)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if (!$watchlist && $legacy->isNotEmpty()) {
                $watchlist = $legacy->shift();
            }

            if (!$watchlist) {
                $watchlist = new Watchlist();
                $watchlist->user_id = $userId;
            }

            $watchlist->tvmaze_id = $request->tvmaze_id;
            $watchlist->movie_name = $request->movie_name;
            $watchlist->cover_photo = $request->movie_img_url;
            $watchlist->movie_type_id = $request->movie_type_id;
            $watchlist->save();

            foreach ($legacy as $duplicate) {
                MovieGenres::where('movie_id', $duplicate->id)
                    ->update(['movie_id' => $watchlist->id]);

                $duplicate->delete();
            }

            if (!MovieGenres::where('movie_id', $watchlist->id)->exists()) {
                foreach ($request->input('movie_genre', []) as $genre) {
                    MovieGenres::create([
                        'genre' => $genre,
                        'movie_id' => $watchlist->id,
                        'user_id' => $userId,
                    ]);
                }
            }

            return $watchlist;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Watchlist status updated.',
                'watchlist_id' => $watchlist->id,
                'movie_type_id' => $watchlist->movie_type_id,
            ]);
        }

        return redirect()->back()
            ->with('success', 'Watchlist status updated.');
    }

    /**
     * Display a movie's details.
     */
    public function show($id)
    {
        $client = new Client();

        $response = $client->get(
            'https://api.tvmaze.com/shows/' . (int) $id
        );

        $movie_details = json_decode($response->getBody());

        return view('site.movie_details', compact('movie_details'));
    }

    /**
     * Remove a movie from the user's watchlist.
     */
    public function destroy($id)
    {
        $watchlist = Watchlist::where('user_id', Auth::id())
            ->findOrFail($id);

        DB::transaction(function () use ($watchlist) {
            MovieGenres::where('movie_id', $watchlist->id)->delete();
            $watchlist->delete();
        });

        return redirect()->route('movie.index')
            ->with('success', 'Movie removed from your watchlist.');
    }

    /**
     * Display recommendations based on similar users' genres.
     */


public function exploreMovie()
{
    $userId = Auth::id();

    $statusWeights = [
        1 => 3,
        2 => 1,
        3 => 2,
        4 => 4,
    ];

    $myWatchlists = Watchlist::with('genres', 'movie_type')
        ->where('user_id', $userId)
        ->get();

    // Profil žanrova trenutnog korisnika.
    $myGenreProfile = [];

    foreach ($myWatchlists as $watchlist) {
        $weight = $statusWeights[$watchlist->movie_type_id] ?? 1;

        foreach ($watchlist->genres as $genre) {
            $name = strtolower(trim($genre->genre));

            if ($name !== '') {
                $myGenreProfile[$name] =
                    ($myGenreProfile[$name] ?? 0) + $weight;
            }
        }
    }

    if (empty($myGenreProfile)) {
        return view('site.explore', [
            'movies_alike' => collect(),
        ]);
    }

    $myTvmazeIds = $myWatchlists
        ->pluck('tvmaze_id')
        ->filter()
        ->map(fn ($id) => (int) $id)
        ->all();

    // Watchliste drugih korisnika.
    $otherWatchlists = Watchlist::with('genres')
        ->where('user_id', '!=', $userId)
        ->whereNotNull('tvmaze_id')
        ->get();

    // Profili drugih korisnika.
    $userProfiles = [];

    foreach ($otherWatchlists as $watchlist) {
        $otherUserId = $watchlist->user_id;
        $weight = $statusWeights[$watchlist->movie_type_id] ?? 1;

        foreach ($watchlist->genres as $genre) {
            $name = strtolower(trim($genre->genre));

            if ($name !== '') {
                $userProfiles[$otherUserId][$name] =
                    ($userProfiles[$otherUserId][$name] ?? 0) + $weight;
            }
        }
    }

    // Sličnost korisnika.
    $similarUsers = [];

    foreach ($userProfiles as $otherUserId => $profile) {
        $dotProduct = 0;
        $myMagnitude = 0;
        $otherMagnitude = 0;

        $allGenres = array_unique(array_merge(
            array_keys($myGenreProfile),
            array_keys($profile)
        ));

        foreach ($allGenres as $genre) {
            $a = $myGenreProfile[$genre] ?? 0;
            $b = $profile[$genre] ?? 0;

            $dotProduct += $a * $b;
            $myMagnitude += $a ** 2;
            $otherMagnitude += $b ** 2;
        }

        if ($myMagnitude > 0 && $otherMagnitude > 0) {
            $similarity = $dotProduct /
                (sqrt($myMagnitude) * sqrt($otherMagnitude));

            if ($similarity > 0) {
                $similarUsers[$otherUserId] = $similarity;
            }
        }
    }

    // Preporuke na osnovu watchlista drugih korisnika.
    $recommendations = [];

    foreach ($otherWatchlists as $watchlist) {
        $otherUserId = $watchlist->user_id;

        if (!isset($similarUsers[$otherUserId])) {
            continue;
        }

        $tvmazeId = (int) $watchlist->tvmaze_id;

        if (in_array($tvmazeId, $myTvmazeIds, true)) {
            continue;
        }

        $similarity = $similarUsers[$otherUserId];
        $statusWeight = $statusWeights[$watchlist->movie_type_id] ?? 1;

        $matchingGenres = 0;
        $totalGenres = 0;

        foreach ($watchlist->genres as $genre) {
            $name = strtolower(trim($genre->genre));

            if ($name !== '') {
                $totalGenres++;

                if (isset($myGenreProfile[$name])) {
                    $matchingGenres++;
                }
            }
        }

        $contentScore = $totalGenres > 0
            ? $matchingGenres / $totalGenres
            : 0;

        $collaborativeScore = $similarity * ($statusWeight / 4);

        $finalScore = (0.7 * $collaborativeScore)
            + (0.3 * $contentScore);

        if (!isset($recommendations[$tvmazeId])) {
            $watchlist->recommendation_score = $finalScore;
            $recommendations[$tvmazeId] = $watchlist;
        } else {
            $recommendations[$tvmazeId]->recommendation_score =
                ($recommendations[$tvmazeId]->recommendation_score
                + $finalScore) / 2;
        }
    }

    // Ako nema dovoljno preporuka, traži dodatne serije na TVmaze API-ju.
    if (count($recommendations) < 10) {
        arsort($myGenreProfile);

        $topGenres = array_slice(
            array_keys($myGenreProfile),
            0,
            5
        );

        foreach ($topGenres as $genre) {
            try {
                $response = \Illuminate\Support\Facades\Http::timeout(15)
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

                    // Preskoči serije koje korisnik već ima.
                    if (in_array($tvmazeId, $myTvmazeIds, true)) {
                        continue;
                    }

                    // Preskoči duplikate.
                    if (isset($recommendations[$tvmazeId])) {
                        continue;
                    }

                    $showGenres = array_map(
                        fn ($item) => strtolower(trim($item)),
                        $show['genres'] ?? []
                    );

                    // Rezultat mora stvarno imati traženi žanr.
                    if (!in_array($genre, $showGenres, true)) {
                        continue;
                    }

                    $matchingGenres = 0;

                    foreach ($showGenres as $showGenre) {
                        if (isset($myGenreProfile[$showGenre])) {
                            $matchingGenres++;
                        }
                    }

                    $score = count($showGenres) > 0
                        ? $matchingGenres / count($showGenres)
                        : 0;

                    $movie = (object) [
                        'tvmaze_id' => $tvmazeId,
                        'movie_name' => $show['name'] ?? 'Unknown',
                        'cover_photo' => $show['image']['medium'] ?? null,
                        'recommendation_score' => $score,
                    ];

                    $recommendations[$tvmazeId] = $movie;
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error(
                    'TVmaze recommendation error: ' . $e->getMessage()
                );
            }
        }
    }

    $movies_alike = collect($recommendations)
        ->sortByDesc('recommendation_score')
        ->take(20)
        ->values();

    return view('site.explore', compact('movies_alike'));
}


}
