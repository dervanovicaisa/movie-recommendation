<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MoviePaginationTest extends TestCase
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
        $this->actingAs(User::factory()->create());
        Http::preventStrayRequests();
    }

    public function test_pages_show_the_correct_movies_and_navigation_even_when_short()
    {
        Http::fake(function (Request $request) {
            $movies = match ((int) $request['page']) {
                0 => [['id' => 1, 'name' => 'First Movie', 'image' => null, 'genres' => []]],
                1 => [['id' => 251, 'name' => 'Second Movie', 'image' => null, 'genres' => []]],
                default => null,
            };

            return $movies === null ? Http::response([], 404) : Http::response($movies);
        });

        $this->get('/home')
            ->assertOk()
            ->assertSee('First Movie')
            ->assertDontSee('Second Movie')
            ->assertSee('Page 1')
            ->assertSee('rel="next"', false)
            ->assertDontSee('rel="prev"', false);

        $this->get('/home?page=2')
            ->assertOk()
            ->assertSee('Second Movie')
            ->assertDontSee('First Movie')
            ->assertSee('Page 2')
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_page_after_the_end_shows_an_empty_state_and_previous_link()
    {
        Http::fake(['api.tvmaze.com/*' => Http::response([], 404)]);

        $this->get('/home?page=3')
            ->assertOk()
            ->assertSee('No movies found on this page.')
            ->assertSee('rel="prev"', false)
            ->assertDontSee('rel="next"', false);
    }

    public function test_invalid_page_is_rejected_without_calling_the_api()
    {
        Http::fake();

        $this->get('/home?page=0')->assertBadRequest();
        $this->get('/home?page=not-a-number')->assertBadRequest();
        Http::assertNothingSent();
    }

    public function test_api_failures_are_not_treated_as_the_end_of_the_list()
    {
        Http::fake(['api.tvmaze.com/*' => Http::response([], 500)]);

        $this->get('/home')->assertInternalServerError();
    }
}
