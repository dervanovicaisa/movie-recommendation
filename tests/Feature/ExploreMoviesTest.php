<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExploreMoviesTest extends TestCase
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
    }

    public function test_new_user_sees_empty_recommendations()
    {
        $this->actingAs(User::factory()->create())
            ->get('/movies/explore')
            ->assertOk()
            ->assertSee('No recommendations yet.');
    }

    public function test_user_with_no_matching_genres_sees_empty_recommendations()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $typeId = DB::table('movie_types')->insertGetId(['type' => 'watching']);
        $movieId = DB::table('watchlists')->insertGetId([
            'user_id' => $user->id,
            'movie_type_id' => $typeId,
        ]);
        DB::table('movie_genres')->insert([
            'user_id' => $user->id,
            'movie_id' => $movieId,
            'genre' => "Children's",
        ]);

        $otherMovieId = DB::table('watchlists')->insertGetId([
            'user_id' => $otherUser->id,
            'movie_type_id' => $typeId,
        ]);
        DB::table('movie_genres')->insert([
            'user_id' => $otherUser->id,
            'movie_id' => $otherMovieId,
            'genre' => 'Drama',
        ]);

        $this->actingAs($user)
            ->get('/movies/explore')
            ->assertOk()
            ->assertSee('No recommendations yet.');
    }
}
