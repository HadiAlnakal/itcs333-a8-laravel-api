<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Notebook',
            'price' => 2.5,
            'stock' => 20
        ]);

        Item::create([
            'name' => 'Pen',
            'price' => 0.5,
            'stock' => 50
        ]);

        Item::create([
            'name' => 'Keyboard',
            'price' => 10,
            'stock' => 15
        ]);

        Item::create([
            'name' => 'Mouse',
            'price' => 5,
            'stock' => 25
        ]);

        Item::create([
            'name' => 'Monitor',
            'price' => 45,
            'stock' => 10
        ]);
    }
}