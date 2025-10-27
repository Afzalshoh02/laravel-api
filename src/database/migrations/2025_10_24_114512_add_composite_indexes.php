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
        Schema::table('sales', function (Blueprint $table) {
            $table->index(['date', 'last_change_date'], 'sales_date_range_idx');
            $table->index(['warehouse_name', 'date'], 'sales_warehouse_date_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['date', 'last_change_date'], 'orders_date_range_idx');
            $table->index(['warehouse_name', 'is_cancel'], 'orders_warehouse_status_idx');
        });

        Schema::table('stocks', function (Blueprint $table) {
            $table->index(['date', 'warehouse_name', 'nm_id'], 'stocks_date_warehouse_nm_idx');
            $table->index(['warehouse_name', 'quantity'], 'stocks_warehouse_quantity_idx');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->index(['date', 'date_close'], 'incomes_date_range_idx');
            $table->index(['warehouse_name', 'nm_id'], 'incomes_warehouse_nm_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex('sales_date_range_idx');
            $table->dropIndex('sales_warehouse_date_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_date_range_idx');
            $table->dropIndex('orders_warehouse_status_idx');
        });

        Schema::table('stocks', function (Blueprint $table) {
            $table->dropIndex('stocks_date_warehouse_nm_idx');
            $table->dropIndex('stocks_warehouse_quantity_idx');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->dropIndex('incomes_date_range_idx');
            $table->dropIndex('incomes_warehouse_nm_idx');
        });
    }
};
