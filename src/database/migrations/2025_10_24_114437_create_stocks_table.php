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
        Schema::create('stocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('date');
            $table->date('last_change_date');
            $table->string('supplier_article', 100);
            $table->string('tech_size', 100);
            $table->bigInteger('barcode');
            $table->integer('quantity');
            $table->boolean('is_supply')->default(false);
            $table->boolean('is_realization')->default(false);
            $table->integer('quantity_full');
            $table->string('warehouse_name', 100);
            $table->integer('in_way_to_client');
            $table->integer('in_way_from_client');
            $table->integer('nm_id');
            $table->string('subject', 100);
            $table->string('category', 100);
            $table->string('brand', 100);
            $table->integer('sc_code');
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 5, 2);

            $table->timestamps();

            $table->index('date');
            $table->index('last_change_date');
            $table->index('nm_id');
            $table->index('warehouse_name');
            $table->index('supplier_article');
            $table->index(['date', 'warehouse_name']);
            $table->index(['warehouse_name', 'nm_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
