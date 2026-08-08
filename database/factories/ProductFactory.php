<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name'     => $this->faker->words(3, true),
            'sku'      => strtoupper(Str::random(8)),
            'category' => $this->faker->randomElement(['Eletrônicos', 'Vestuário', 'Casa', 'Esporte', 'Livros']),
            'price'    => $this->faker->randomFloat(2, 10, 2000),
            'stock'    => $this->faker->numberBetween(0, 500),
            'status'   => $this->faker->randomElement(['published', 'draft']),
        ];
    }
}
