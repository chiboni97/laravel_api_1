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
        Schema::table('stocks', function (Blueprint $table) {
            $table->string('date')->nullable()->change();
            $table->string('last_change_date')->nullable()->change();
            $table->string('supplier_article')->nullable()->change();
            $table->string('tech_size')->nullable()->change();
            $table->integer('barcode')->nullable()->change();
            $table->integer('quantity')->nullable()->change();
            $table->boolean('is_supply')->nullable()->change();
            $table->boolean('is_realization')->nullable()->change();
            $table->integer('quantity_full')->nullable()->change();
            $table->string('warehouse_name')->nullable()->change();
            $table->integer('in_way_to_client')->nullable()->change();
            $table->integer('in_way_from_client')->nullable()->change();
            $table->integer('nm_id')->nullable()->change();
            $table->string('subject')->nullable()->change();
            $table->string('category')->nullable()->change();
            $table->string('brand')->nullable()->change();
            $table->integer('sc_code')->nullable()->change();
            $table->string('price')->nullable()->change();
            $table->string('discount')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->string('date')->nullable(false)->change();
            $table->string('last_change_date')->nullable(false)->change();
            $table->string('supplier_article')->nullable(false)->change();
            $table->string('tech_size')->nullable(false)->change();
            $table->integer('barcode')->nullable(false)->change();
            $table->integer('quantity')->nullable(false)->change();
            $table->boolean('is_supply')->nullable(false)->change();
            $table->boolean('is_realization')->nullable(false)->change();
            $table->integer('quantity_full')->nullable(false)->change();
            $table->string('warehouse_name')->nullable(false)->change();
            $table->integer('in_way_to_client')->nullable(false)->change();
            $table->integer('in_way_from_client')->nullable(false)->change();
            $table->integer('nm_id')->nullable(false)->change();
            $table->string('subject')->nullable(false)->change();
            $table->string('category')->nullable(false)->change();
            $table->string('brand')->nullable(false)->change();
            $table->integer('sc_code')->nullable(false)->change();
            $table->string('price')->nullable(false)->change();
            $table->string('discount')->nullable(false)->change();
        });
    }
};
