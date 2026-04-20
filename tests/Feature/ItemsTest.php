<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ItemsTest extends TestCase
{
    use RefreshDatabase;

    public function test_items_page_loads_successfully(): void
    {
        $response = $this->get('/items');
        $response->assertStatus(200);
        $response->assertSee('Car Fleet Listing');
    }

    public function test_items_page_shows_a_vehicle_record(): void
    {
        $category = Category::create(['name' => 'Economy']);

        Item::create([
            'product'     => 'Toyota Corolla',
            'category'    => 'Economy',
            'quantity'    => 5,
            'price'       => 60,
            'category_id' => $category->id,
        ]);

        $response = $this->get('/items');
        $response->assertStatus(200);
        $response->assertSee('Toyota Corolla');
        $response->assertSee('Economy');
    }

    public function test_store_validation_rejects_empty_submission(): void
    {
        $response = $this->post('/items', []);
        $response->assertSessionHasErrors([
            'product',
            'category',
            'quantity',
            'price',
        ]);
    }
}