<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Core\Infrastructure\Eloquent\Models\Sale;
use App\Core\Infrastructure\Eloquent\Models\Order;
use App\Core\Infrastructure\Eloquent\Models\Stock;
use App\Core\Infrastructure\Eloquent\Models\Income;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Sale::factory()->count(100)->create();
        Order::factory()->count(100)->create();
        Stock::factory()->count(50)->create();
        Income::factory()->count(80)->create();
    }
}
