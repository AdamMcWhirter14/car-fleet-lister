<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class ItemSeederJSON extends Seeder
{
    public function run(): void
    {
        Item::truncate();
        Category::truncate();

        $json = File::get(database_path('data/cars.json'));
        $vehicles = json_decode($json, true);

        $categoryMap = [];

        foreach ($vehicles as $v) {
            $name = $v['category'];
            if (! isset($categoryMap[$name])) {
                $category = Category::create(['name' => $name]);
                $categoryMap[$name] = $category->id;
            }
        }

        foreach ($vehicles as $v) {
            Item::create([
                'product'     => $v['product'],
                'category'    => $v['category'],
                'category_id' => $categoryMap[$v['category']],
                'quantity'    => $v['quantity'],
                'price'       => $v['price'],
            ]);
        }

        $this->command->info('Seeded ' . count($vehicles) . ' vehicles from cars.json');
    }
}