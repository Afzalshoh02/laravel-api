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
        Schema::create('incomes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('income_id');
            $table->string('number', 50)->nullable();
            $table->date('date');
            $table->date('last_change_date');
            $table->string('supplier_article', 100);
            $table->string('tech_size', 100);
            $table->bigInteger('barcode');
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->date('date_close');
            $table->string('warehouse_name', 100);
            $table->integer('nm_id');

            $table->timestamps();

            $table->index('date');
            $table->index('last_change_date');
            $table->index('income_id');
            $table->index('nm_id');
            $table->index('warehouse_name');
            $table->index('date_close');
            $table->index(['date', 'warehouse_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incomes');
    }
};
