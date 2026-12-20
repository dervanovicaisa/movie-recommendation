<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Watchlist;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WatchlistStatusTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');
        $this->artisan('migrate', ['--force' => true])->assertSuccessful();
        DB::table('movie_types')->insert([
            ['id' => 1, 'type' => 'watched'],
            ['id' => 3, 'type' => 'want to watch'],
        ]);
    }

    public function test_changing_status_updates_one_movie_for_the_current_user()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $data = [
            'tvmaze_id' => 123,
            'movie_name' => 'A Movie',
            'movie_img_url' => 'https://example.com/image.jpg',
            'movie_genre' => ['Science-Fiction', 'Drama'],
            'movie_type_id' => 1,
            'user_id' => $otherUser->id,
        ];

        $this->actingAs($user)->post('/movie', $data)->assertRedirect();
        $data['movie_type_id'] = 3;
        $this->post('/movie', $data)->assertRedirect();
        $this->post('/movie', $data)->assertRedirect();

        $this->assertDatabaseCount('watchlists', 1);
        $this->assertDatabaseHas('watchlists', [
            'user_id' => $user->id,
            'tvmaze_id' => 123,
            'movie_type_id' => 3,
        ]);
        $this->assertDatabaseCount('movie_genres', 2);

        $this->actingAs($otherUser)->post('/movie', $data)->assertRedirect();
        $data['tvmaze_id'] = 456;
        $this->actingAs($user)->post('/movie', $data)->assertRedirect();
        $this->assertDatabaseCount('watchlists', 3);
    }

    public function test_updating_a_legacy_movie_combines_duplicates_and_keeps_genres()
    {
        $user = User::factory()->create();
        $movie = [
            'user_id' => $user->id,
            'movie_name' => 'A Movie',
            'cover_photo' => 'https://example.com/image.jpg',
            'movie_type_id' => 1,
        ];
        $first = Watchlist::create($movie);
        $second = Watchlist::create(array_merge($movie, ['movie_type_id' => 3]));
        DB::table('movie_genres')->insert([
            ['user_id' => $user->id, 'movie_id' => $first->id, 'genre' => 'Drama'],
            ['user_id' => $user->id, 'movie_id' => $second->id, 'genre' => 'Comedy'],
        ]);

        $this->actingAs($user)->post('/movie', [
            'tvmaze_id' => 123,
            'movie_name' => $movie['movie_name'],
            'movie_img_url' => $movie['cover_photo'],
            'movie_type_id' => 3,
        ])->assertRedirect();

        $this->assertDatabaseCount('watchlists', 1);
        $this->assertDatabaseHas('watchlists', ['id' => $first->id, 'tvmaze_id' => 123, 'movie_type_id' => 3]);
        $this->assertDatabaseHas('movie_genres', ['movie_id' => $first->id, 'genre' => 'Comedy']);
        $this->assertDatabaseCount('movie_genres', 2);
    }

    public function test_guests_cannot_add_movies()
    {
        $this->post('/movie', [])->assertRedirect('/login');
        $this->assertDatabaseCount('watchlists', 0);
    }

    public function test_status_selector_shows_saved_status_and_allows_resolving_legacy_duplicates()
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $movie = (object) [
            'id' => 123,
            'name' => 'A Movie',
            'image' => (object) ['original' => 'https://example.com/image.jpg'],
            'genres' => [],
        ];
        $saved = Watchlist::create([
            'user_id' => $user->id,
            'movie_name' => $movie->name,
            'cover_photo' => $movie->image->original,
            'movie_type_id' => 1,
        ]);
        $data = [
            'movies' => [$movie],
            'movie_type' => \App\Models\MovieType::all(),
            'watchlists' => collect([$saved]),
            'page' => 1,
            'hasNextPage' => true,
        ];

        $this->view('site.index', $data)
            ->assertSee('value="1" class="movie_type" selected', false);

        $data['watchlists']->push(Watchlist::create([
            'user_id' => $user->id,
            'movie_name' => $movie->name,
            'cover_photo' => $movie->image->original,
            'movie_type_id' => 3,
        ]));
        $this->view('site.index', $data)
            ->assertSee('value="" selected disabled', false);
    }

    public function test_user_can_remove_a_movie_and_its_genres()
    {
        $user = User::factory()->create();
        $movie = Watchlist::create([
            'user_id' => $user->id,
            'movie_name' => 'A Movie',
            'movie_type_id' => 1,
        ]);
        DB::table('movie_genres')->insert([
            'user_id' => $user->id,
            'movie_id' => $movie->id,
            'genre' => 'Drama',
        ]);

        $this->actingAs($user)->get('/movie')
            ->assertOk()
            ->assertSee('Remove A Movie from watchlist')
            ->assertSee(route('movie.destroy', $movie->id));

        $this->delete(route('movie.destroy', $movie->id))
            ->assertRedirect(route('movie.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('watchlists', ['id' => $movie->id]);
        $this->assertDatabaseMissing('movie_genres', ['movie_id' => $movie->id]);
    }

    public function test_users_cannot_remove_another_users_movie()
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $movie = Watchlist::create([
            'user_id' => $owner->id,
            'movie_name' => 'A Movie',
            'movie_type_id' => 3,
        ]);

        $this->delete(route('movie.destroy', $movie->id))->assertRedirect('/login');
        $this->actingAs($otherUser)->delete(route('movie.destroy', $movie->id))->assertNotFound();
        $this->assertDatabaseHas('watchlists', ['id' => $movie->id, 'user_id' => $owner->id]);
    }

    public function test_each_watchlist_status_has_a_remove_button()
    {
        $user = User::factory()->create();
        DB::table('movie_types')->insert([
            ['id' => 2, 'type' => 'not finished'],
            ['id' => 4, 'type' => 'watching'],
        ]);
        foreach ([1, 2, 3, 4] as $status) {
            Watchlist::create([
                'user_id' => $user->id,
                'movie_name' => 'Movie ' . $status,
                'movie_type_id' => $status,
            ]);
        }

        $response = $this->actingAs($user)->get('/movie')->assertOk();
        foreach ([1, 2, 3, 4] as $status) {
            $response->assertSee('Remove Movie ' . $status . ' from watchlist');
        }
    }
}
