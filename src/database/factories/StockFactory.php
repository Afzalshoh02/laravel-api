<?php

namespace Database\Factories;

use App\Core\Infrastructure\Eloquent\Models\Stock;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockFactory extends Factory
{
    protected $model = Stock::class;

    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(),
            'date' => now()->format('Y-m-d'),
            'last_change_date' => $this->faker->dateTimeBetween('-1 year'),
            'supplier_article' => $this->faker->lexify('????????'),
            'tech_size' => $this->faker->lexify('????????'),
            'barcode' => $this->faker->numberBetween(100000000, 999999999),
            'quantity' => $this->faker->numberBetween(0, 100),
            'is_supply' => false,
            'is_realization' => true,
            'quantity_full' => $this->faker->numberBetween(0, 100),
            'warehouse_name' => $this->faker->randomElement(['Коледино', 'Краснодар', 'Екатеринбург']),
            'in_way_to_client' => $this->faker->numberBetween(0, 10),
            'in_way_from_client' => $this->faker->numberBetween(0, 10),
            'nm_id' => $this->faker->numberBetween(100000000, 999999999),
            'subject' => $this->faker->lexify('????????'),
            'category' => $this->faker->lexify('????????'),
            'brand' => $this->faker->lexify('????????'),
            'sc_code' => $this->faker->numberBetween(100000000, 999999999),
            'price' => $this->faker->randomFloat(2, 100, 5000),
            'discount' => $this->faker->randomFloat(2, 0, 30),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
