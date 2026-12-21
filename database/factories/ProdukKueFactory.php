<?php

namespace Database\Factories;

use App\Models\ProdukKue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProdukKue>
 */
class ProdukKueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kue' => fake()->randomElement([
                'Brownies Cokelat',
                'Brownies Keju',
                'Donat Cokelat',
                'Donat Strawberry',
                'Chocolate Cake',
                'Red Velvet Cake',
                'Cheesecake',
                'Black Forest',
            ]),
            'kategori' => fake()->randomElement([
                'Brownies',
                'Coklat',
                'cake',
                'donat',
            ]),
            'harga' => fake()->numberBetween(15000, 150000),
            'stok' => fake()->numberBetween(0, 50),
        ];
    }
}