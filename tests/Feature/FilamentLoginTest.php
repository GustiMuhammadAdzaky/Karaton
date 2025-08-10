<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FilamentLoginTest extends TestCase
{

    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }
    /**
     * A basic feature test example.
     */
    public function test_guest_is_redirected_to_login_when_accessing_filament()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('admin/login');
    }

    public function test_authenticated_user_can_access_filament_dashboard()
    {
        $response = $this->actingAs($this->user)->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('Dashboard');
    }

    public function test_authenticated_user_can_access_room_tour_index()
    {
        $response = $this->actingAs($this->user)->get('/admin/room-tours');
        $response->assertStatus(200);
        $response->assertSee('Room Tours');
    }

    
}
