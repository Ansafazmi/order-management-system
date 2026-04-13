<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\User;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_can_be_created_from_form()
    {
        $user = User::factory()->create();

        // Insert a product to satisfy the foreign key constraint
        \Illuminate\Support\Facades\DB::table('products')->insert([
            'id' => 1,
            'name' => 'Sample Product',
            'price' => 50.00,
            'stock' => 10,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->actingAs($user);

        $response = $this->post(route('orders.store'), [
            'items' => [
                ['id' => 1, 'qty' => 2, 'price' => 50.00],
            ],
        ]);

        $response->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_amount' => '100.00',
        ]);

        $this->assertDatabaseHas('order_items', [
            'product_id' => 1,
            'quantity' => 2,
            'price' => '50.00',
        ]);
    }
}
