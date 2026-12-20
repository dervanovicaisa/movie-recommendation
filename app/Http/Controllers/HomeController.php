<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp;
use GuzzleHttp\Client;
use App\Models\MovieType;
use App\Models\Watchlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

use function PHPUnit\Framework\isEmpty;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $page = filter_var($request->query('page', 1), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => PHP_INT_MAX - 1],
        ]);
        abort_if($page === false, 400, 'Invalid page number.');

        $after = $request->query('after');
        $before = $request->query('before');
        abort_if($after !== null && $before !== null, 400, 'Invalid movie cursor.');
        if ($after !== null) {
            $after = filter_var($after, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            abort_if($after === false, 400, 'Invalid movie cursor.');
        }
        if ($before !== null) {
            $before = filter_var($before, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            abort_if($before === false, 400, 'Invalid movie cursor.');
        }
        abort_if($page === 1 && $after !== null, 400, 'Invalid movie cursor.');
        abort_if($page > 100 && $after === null && $before === null, 400, 'A movie cursor is required.');

        $movies = [];
        if ($before !== null) {
            $sourcePage = intdiv($before, 250);
            while (count($movies) < 10 && $sourcePage >= 0) {
                $shows = $this->showsPage($sourcePage);
                if ($shows === null) {
                    abort(404, 'Movie page not found.');
                }
                $shows = array_values(array_filter($shows, fn ($show) => $show->id < $before));
                $movies = array_merge(array_slice($shows, -(10 - count($movies))), $movies);
                $sourcePage--;
            }
            $hasNextPage = count($movies) > 0;
        } else {
            $sourcePage = $after === null ? 0 : intdiv($after, 250);
            $skip = $after === null ? ($page - 1) * 10 : 0;
            while (count($movies) < 11) {
                $shows = $this->showsPage($sourcePage);
                if ($shows === null) {
                    if ($sourcePage === 0 && $page === 1) {
                        abort(502, 'TVMaze did not return the movie list.');
                    }
                    break;
                }
                if ($after !== null) {
                    $shows = array_values(array_filter($shows, fn ($show) => $show->id > $after));
                }
                if ($skip >= count($shows)) {
                    $skip -= count($shows);
                } else {
                    $movies = array_merge($movies, array_slice($shows, $skip, 11 - count($movies)));
                    $skip = 0;
                }
                $sourcePage++;
            }
            $hasNextPage = count($movies) > 10;
            $movies = array_slice($movies, 0, 10);
        }

        $movie_type = MovieType::all();
        $watchlists = Watchlist::where('user_id', Auth::id())->get();
        return view("site.index", compact('movies', 'movie_type', 'watchlists', 'page', 'hasNextPage'));
    }

    private function showsPage(int $page): ?array
    {
        $response = Http::timeout(10)->get('http://api.tvmaze.com/shows', ['page' => $page]);
        if ($response->status() === 404) {
            return null;
        }

        $shows = json_decode($response->throw()->body(), false, 512, JSON_THROW_ON_ERROR);
        if (! is_array($shows) || ! array_is_list($shows)) {
            throw new \UnexpectedValueException('TVMaze returned an invalid shows list.');
        }
        foreach ($shows as $show) {
            if (! isset($show->id) || ! is_int($show->id) || $show->id < 1) {
                throw new \UnexpectedValueException('TVMaze returned an invalid show ID.');
            }
        }

        return $shows;
    }
    public function search(Request $request)
    {
        $search = $request->search_keyword;
        $client = new Client();
        $res = $client->get('http://api.tvmaze.com/search/shows?q=' . $search);
        $movie_search = json_decode($res->getBody());
        return view("layouts.search",compact('movie_search'));
    }

}
