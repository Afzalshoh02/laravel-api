<?php

namespace Database\Factories;

use App\Core\Infrastructure\Eloquent\Models\Income;
use Illuminate\Database\Eloquent\Factories\Factory;

class IncomeFactory extends Factory
{
    protected $model = Income::class;

    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(),
            'income_id' => $this->faker->numberBetween(10000000, 99999999),
            'number' => '',
            'date' => $this->faker->dateTimeBetween('-1 year'),
            'last_change_date' => $this->faker->dateTimeBetween('-1 year'),
            'supplier_article' => $this->faker->lexify('????????'),
            'tech_size' => $this->faker->lexify('????????'),
            'barcode' => $this->faker->numberBetween(100000000, 999999999),
            'quantity' => $this->faker->numberBetween(1, 100),
            'total_price' => $this->faker->randomFloat(2, 0, 10000),
            'date_close' => $this->faker->dateTimeBetween('-1 year'),
            'warehouse_name' => $this->faker->randomElement(['Коледино', 'Краснодар', 'Екатеринбург - Перспективный 12']),
            'nm_id' => $this->faker->numberBetween(100000000, 999999999),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
