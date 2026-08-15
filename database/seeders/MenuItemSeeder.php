<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        MenuItem::create([
            'name' => 'Pizza Margherita',
            'description' => 'Salsa de tomate, mozzarella fresca y albahaca.',
            'price' => 12.50,
            'category' => 'Platos Fuertes',
            'is_available' => true,
        ]);

        MenuItem::create([
            'name' => 'Hamburguesa Clásica',
            'description' => 'Carne de res, queso cheddar, lechuga y tomate.',
            'price' => 8.99,
            'category' => 'Platos Fuertes',
            'is_available' => true,
        ]);

        MenuItem::create([
            'name' => 'Limonada Natural',
            'description' => 'Bebida refrescante con limón recién exprimido.',
            'price' => 2.50,
            'category' => 'Bebidas',
            'is_available' => true,
        ]);
    }
}