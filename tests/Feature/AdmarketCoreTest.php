<?php

namespace Tests\Feature;

use App\Models\AdvertisingBoard;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdmarketCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('ADMARKET');
        $this->get('/categories')->assertStatus(200);
        $this->get('/boards')->assertStatus(200);
        $this->get('/map')->assertStatus(200);
        $this->get('/news')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
    }

    public function test_map_api_returns_seeded_boards(): void
    {
        $response = $this->getJson('/api/map/boards');
        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['count', 'data' => [['id', 'name', 'latitude', 'longitude', 'status']]]);
    }

    public function test_rbac_protects_admin_and_seller_routes(): void
    {
        $customer = User::where('email', 'customer@admarket.vn')->firstOrFail();
        $seller = User::where('email', 'seller@admarket.vn')->firstOrFail();
        $admin = User::where('email', 'admin@admarket.vn')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/seller')->assertStatus(403);

        $this->actingAs($seller)->get('/seller')->assertStatus(200);
        $this->actingAs($seller)->get('/admin')->assertStatus(403);

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_cart_and_checkout_prevents_overlapping_bookings(): void
    {
        $customer = User::where('email', 'customer@admarket.vn')->firstOrFail();
        $board = AdvertisingBoard::where('code', 'ADM-HCM-001')->firstOrFail();

        $start = now()->addDays(10)->toDateString();
        $end = now()->addDays(30)->toDateString();

        $this->actingAs($customer)->post('/cart/add', [
            'board_id' => $board->id,
            'start_date' => $start,
            'end_date' => $end,
        ])->assertRedirect('/cart');

        $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'Lê Thị Khách Hàng',
            'customer_email' => 'customer@admarket.vn',
            'customer_phone' => '0909888777',
            'customer_address' => '88 Võ Văn Tần, Quận 3, TP.HCM',
            'payment_method' => 'bank_transfer',
        ])->assertRedirect();

        $this->getJson("/api/boards/{$board->id}/availability?start_date={$start}&end_date={$end}")
            ->assertStatus(200)
            ->assertJsonPath('available', false);
    }
}
