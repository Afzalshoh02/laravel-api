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
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('g_number', 100);
            $table->datetime('date');
            $table->date('last_change_date');
            $table->string('supplier_article', 100);
            $table->string('tech_size', 100);
            $table->bigInteger('barcode');
            $table->decimal('total_price', 10, 2);
            $table->integer('discount_percent');
            $table->string('warehouse_name', 100);
            $table->string('oblast', 100);
            $table->integer('income_id');
            $table->string('odid', 50);
            $table->integer('nm_id');
            $table->string('subject', 100);
            $table->string('category', 100);
            $table->string('brand', 100);
            $table->boolean('is_cancel')->default(false);
            $table->datetime('cancel_dt')->nullable();

            $table->timestamps();

            $table->index('date');
            $table->index('last_change_date');
            $table->index('nm_id');
            $table->index('income_id');
            $table->index('warehouse_name');
            $table->index('is_cancel');
            $table->index(['date', 'is_cancel']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
