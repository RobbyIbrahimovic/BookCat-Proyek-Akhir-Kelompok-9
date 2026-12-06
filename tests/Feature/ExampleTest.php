<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_guest_can_reach_login_and_catalog_from_the_homepage(): void
    {
        $this->assertGuest();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Login');
        $response->assertSee('Lihat Semua Menu');
        $response->assertSee(route('login'));
        $response->assertSee(route('catalog.index'));
        $response->assertSee('+62 858-9589-3230');
        $response->assertSee('https://wa.me/6285895893230');
    }

    public function test_authenticated_user_sees_their_name_and_logout_action(): void
    {
        $user = User::factory()->create(['name' => 'Demo Customer']);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Hai, Demo Customer');
        $response->assertSee(route('logout'));
        $response->assertSee('Keluar');
    }
}
