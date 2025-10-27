<?php

namespace Database\Factories;

use App\Core\Infrastructure\Eloquent\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

class SaleFactory extends Factory
{
    protected $model = Sale::class;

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
            'discount_percent' => $this->faker->randomFloat(2, 0, 50),
            'is_supply' => false,
            'is_realization' => true,
            'promo_code_discount' => null,
            'warehouse_name' => $this->faker->randomElement(['Коледино', 'Краснодар', 'Екатеринбург']),
            'country_name' => 'Россия',
            'oblast_okrug_name' => $this->faker->randomElement(['Центральный федеральный округ', 'Южный федеральный округ']),
            'region_name' => $this->faker->city,
            'income_id' => $this->faker->numberBetween(10000000, 99999999),
            'sale_id' => 'S' . $this->faker->numberBetween(1000000000, 9999999999),
            'odid' => null,
            'spp' => $this->faker->randomElement(['8', '10', '12']),
            'for_pay' => $this->faker->randomFloat(2, 50, 5000),
            'finished_price' => $this->faker->randomFloat(2, 100, 5000),
            'price_with_disc' => $this->faker->randomFloat(2, 100, 5000),
            'nm_id' => $this->faker->numberBetween(100000000, 999999999),
            'subject' => $this->faker->lexify('????????'),
            'category' => $this->faker->lexify('????????'),
            'brand' => $this->faker->lexify('????????'),
            'is_storno' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
