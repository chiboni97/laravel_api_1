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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('g_number')->nullable()->change();
            $table->string('date')->nullable()->change();
            $table->string('last_change_date')->nullable()->change();
            $table->string('supplier_article')->nullable()->change();
            $table->string('tech_size')->nullable()->change();
            $table->integer('barcode')->nullable()->change();
            $table->string('total_price')->nullable()->change();
            $table->integer('discount_percent')->nullable()->change();
            $table->string('warehouse_name')->nullable()->change();
            $table->string('oblast')->nullable()->change();
            $table->integer('income_id')->nullable()->change();
            $table->integer('odid')->nullable()->change();
            $table->integer('nm_id')->nullable()->change();
            $table->string('subject')->nullable()->change();
            $table->string('category')->nullable()->change();
            $table->string('brand')->nullable()->change();
            $table->boolean('is_cancel')->nullable()->change();
            $table->integer('cancel_dt')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('g_number')->nullable(false)->change();
            $table->string('date')->nullable(false)->change();
            $table->string('last_change_date')->nullable(false)->change();
            $table->string('supplier_article')->nullable(false)->change();
            $table->string('tech_size')->nullable(false)->change();
            $table->integer('barcode')->nullable(false)->change();
            $table->string('total_price')->nullable(false)->change();
            $table->integer('discount_percent')->nullable(false)->change();
            $table->string('warehouse_name')->nullable(false)->change();
            $table->string('oblast')->nullable(false)->change();
            $table->integer('income_id')->nullable(false)->change();
            $table->string('odid')->nullable(false)->change();
            $table->integer('nm_id')->nullable(false)->change();
            $table->string('subject')->nullable(false)->change();
            $table->string('category')->nullable(false)->change();
            $table->string('brand')->nullable(false)->change();
            $table->boolean('is_cancel')->nullable(false)->change();
            $table->integer('cancel_dt')->nullable(false)->change();
        });
    }
};
