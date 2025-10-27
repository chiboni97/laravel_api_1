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
            $table->string('g_number')->nullable()->change();
            $table->string('date')->nullable()->change();
            $table->string('last_change_date')->nullable()->change();
            $table->string('supplier_article')->nullable()->change();
            $table->string('tech_size')->nullable()->change();
            $table->integer('barcode')->nullable()->change();
            $table->string('total_price')->nullable()->change();
            $table->string('discount_percent')->nullable()->change();
            $table->boolean('is_supply')->nullable()->change();
            $table->boolean('is_realization')->nullable()->change();
            $table->boolean('promo_code_discount')->nullable()->change();
            $table->string('warehouse_name')->nullable()->change();
            $table->string('country_name')->nullable()->change();
            $table->string('oblast_okrug_name')->nullable()->change();
            $table->string('region_name')->nullable()->change();
            $table->integer('income_id')->nullable()->change();
            $table->integer('odid')->nullable()->change();
            $table->string('spp')->nullable()->change();
            $table->string('for_pay')->nullable()->change();
            $table->string('finished_price')->nullable()->change();
            $table->string('price_with_disc')->nullable()->change();
            $table->integer('nm_id')->nullable()->change();
            $table->string('subject')->nullable()->change();
            $table->string('category')->nullable()->change();
            $table->string('brand')->nullable()->change();
            $table->integer('is_storno')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
        $table->string('g_number')->nullable(false)->change();
        $table->string('date')->nullable(false)->change();
        $table->string('last_change_date')->nullable(false)->change();
        $table->string('supplier_article')->nullable(false)->change();
        $table->string('tech_size')->nullable(false)->change();
        $table->integer('barcode')->nullable(false)->change();
        $table->string('total_price')->nullable(false)->change();
        $table->string('discount_percent')->nullable(false)->change();
        $table->boolean('is_supply')->nullable(false)->change();
        $table->boolean('is_realization')->nullable(false)->change();
        $table->boolean('promo_code_discount')->nullable(false)->change();
        $table->string('warehouse_name')->nullable(false)->change();
        $table->string('country_name')->nullable(false)->change();
        $table->string('oblast_okrug_name')->nullable(false)->change();
        $table->string('region_name')->nullable(false)->change();
        $table->integer('income_id')->nullable(false)->change();
        $table->integer('odid')->nullable(false)->change();
        $table->string('spp')->nullable(false)->change();
        $table->string('for_pay')->nullable(false)->change();
        $table->string('finished_price')->nullable(false)->change();
        $table->string('price_with_disc')->nullable(false)->change();
        $table->integer('nm_id')->nullable(false)->change();
        $table->string('subject')->nullable(false)->change();
        $table->string('category')->nullable(false)->change();
        $table->string('brand')->nullable(false)->change();
        $table->integer('is_storno')->nullable(false)->change();
    });
    }
};
