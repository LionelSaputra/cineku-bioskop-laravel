<?php

namespace Tests\Feature;

use App\Models\Movie;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\MovieSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BioskopFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_now_playing_movies(): void
    {
        $this->seed(MovieSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Now Playing');
        $response->assertSee('id="detailDropdown"', false);
        $response->assertSee('Horizon Beyond');
        $response->assertSee('Midnight Protocol');
    }

    public function test_movie_detail_page_renders_and_prompts_guest_to_login(): void
    {
        $this->seed(MovieSeeder::class);
        $movie = Movie::firstOrFail();

        $response = $this->get(route('movies.show', $movie));

        $response->assertStatus(200);
        $response->assertSee($movie->title);
        $response->assertSee('Sutradara');
        $response->assertSee($movie->director);
        $response->assertSee('Pemeran Utama');
        $response->assertSee($movie->cast);
        $response->assertSee('Studio');
        $response->assertSee($movie->studio);
        $response->assertSee((string) $movie->release_year);
        $response->assertSee('Login diperlukan untuk membeli tiket');
    }

    public function test_all_six_auth_routes_are_registered_and_accessible(): void
    {
        $this->get('/register')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/password/reset')->assertStatus(200);

        $user = User::factory()->create(['email_verified_at' => null]);

        $this->actingAs($user)->get('/email/verify')->assertStatus(200);
        $this->actingAs($user)->get('/password/confirm')->assertStatus(200);

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_for_protected_ticket_routes(): void
    {
        $this->seed(MovieSeeder::class);
        $movie = Movie::firstOrFail();

        $this->get(route('tickets.index'))->assertRedirect('/login');
        $this->post(route('tickets.store', $movie), [
            'show_date' => now()->addDay()->toDateString(),
            'show_time' => '19:00',
            'quantity' => 2,
        ])->assertRedirect('/login');
    }

    public function test_buy_ticket_validation_rejects_invalid_input(): void
    {
        $this->seed(MovieSeeder::class);
        $movie = Movie::firstOrFail();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tickets.store', $movie), [
            'show_date' => now()->subDay()->toDateString(),
            'show_time' => '99:99',
            'quantity' => 10,
        ]);

        $response->assertSessionHasErrors(['show_date', 'show_time', 'quantity']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_authenticated_user_can_buy_view_complete_my_ticket_and_cancel(): void
    {
        $this->seed(MovieSeeder::class);
        $movie = Movie::firstOrFail();
        $user = User::factory()->create();

        $buyResponse = $this->actingAs($user)->post(route('tickets.store', $movie), [
            'show_date' => now()->addDay()->toDateString(),
            'show_time' => '19:00',
            'quantity' => 3,
        ]);

        $ticket = Ticket::firstOrFail();

        $buyResponse->assertRedirect(route('tickets.complete', $ticket));
        $this->assertEquals($movie->price * 3, $ticket->total_price);
        $this->assertEquals($user->id, $ticket->user_id);

        $this->actingAs($user)
            ->get(route('tickets.complete', $ticket))
            ->assertStatus(200)
            ->assertSee($ticket->booking_code)
            ->assertSee($movie->title);

        $this->actingAs($user)
            ->get(route('tickets.index'))
            ->assertStatus(200)
            ->assertSee($ticket->booking_code)
            ->assertSee('3 tiket');

        $this->actingAs($user)
            ->delete(route('tickets.destroy', $ticket))
            ->assertRedirect(route('tickets.index'));

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_user_cannot_view_or_delete_another_users_ticket(): void
    {
        $this->seed(MovieSeeder::class);
        $movie = Movie::firstOrFail();
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ticket = Ticket::create([
            'user_id' => $owner->id,
            'movie_id' => $movie->id,
            'booking_code' => 'TIX-OWNER1',
            'show_date' => now()->addDay()->toDateString(),
            'show_time' => '16:00',
            'quantity' => 2,
            'total_price' => $movie->price * 2,
            'status' => 'Paid',
        ]);

        $this->actingAs($otherUser)
            ->get(route('tickets.complete', $ticket))
            ->assertStatus(403);

        $this->actingAs($otherUser)
            ->delete(route('tickets.destroy', $ticket))
            ->assertStatus(403);

        $this->assertDatabaseHas('tickets', ['id' => $ticket->id]);
    }
}
