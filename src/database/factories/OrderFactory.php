<?php

namespace Database\Factories;

use App\Core\Infrastructure\Eloquent\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'id' => $this->faker->uuid(),
            'g_number' => $this->faker->numerify('####################'),
            'date' => $this->faker->dateTimeBetween('-1 year'),
            'last_change_date' => $this->faker->dateTimeBetween('-1 year'),
            'supplier_article' => $this->faker->lexify('????????'),
            'tech_size' => $this->faker->lexify('????????'),
            'barcode' => $this->faker->numberBetween(100000000, 999999999),
            'total_price' => $this->faker->randomFloat(2, 100, 10000),
            'discount_percent' => $this->faker->numberBetween(0, 70),
            'warehouse_name' => $this->faker->randomElement(['Коледино', 'Краснодар', 'Екатеринбург']),
            'oblast' => $this->faker->city,
            'income_id' => $this->faker->numberBetween(10000000, 99999999),
            'odid' => '0',
            'nm_id' => $this->faker->numberBetween(100000000, 999999999),
            'subject' => $this->faker->lexify('????????'),
            'category' => $this->faker->lexify('????????'),
            'brand' => $this->faker->lexify('????????'),
            'is_cancel' => false,
            'cancel_dt' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
