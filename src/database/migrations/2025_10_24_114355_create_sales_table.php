<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('g_number', 100);
            $table->date('date');
            $table->date('last_change_date');
            $table->string('supplier_article', 100);
            $table->string('tech_size', 100);
            $table->bigInteger('barcode');
            $table->decimal('total_price', 10, 2);
            $table->decimal('discount_percent', 5, 2)->nullable();
            $table->boolean('is_supply')->default(false);
            $table->boolean('is_realization')->default(false);
            $table->decimal('promo_code_discount', 10, 2)->nullable();
            $table->string('warehouse_name', 100);
            $table->string('country_name', 100);
            $table->string('oblast_okrug_name', 100);
            $table->string('region_name', 100);
            $table->integer('income_id');
            $table->string('sale_id', 50);
            $table->bigInteger('odid')->nullable();
            $table->string('spp', 10);
            $table->decimal('for_pay', 10, 2);
            $table->decimal('finished_price', 10, 2);
            $table->decimal('price_with_disc', 10, 2);
            $table->integer('nm_id');
            $table->string('subject', 100);
            $table->string('category', 100);
            $table->string('brand', 100);
            $table->boolean('is_storno')->nullable()->default(false);

            $table->timestamps();

            $table->index('date');
            $table->index('last_change_date');
            $table->index('nm_id');
            $table->index('income_id');
            $table->index('warehouse_name');
            $table->index(['date', 'warehouse_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
