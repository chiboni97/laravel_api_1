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
        Schema::table('incomes', function (Blueprint $table) {
            $table->integer('income_id')->nullable();
            $table->string('number')->nullable()->change();
            $table->string('date')->nullable()->change();
            $table->string('last_change_date')->nullable()->change();
            $table->string('supplier_article')->nullable()->change();
            $table->string('tech_size')->nullable()->change();
            $table->integer('barcode')->nullable()->change();
            $table->integer('quantity')->nullable()->change();
            $table->string('total_price')->nullable()->change();
            $table->string('date_close')->nullable()->change();
            $table->string('warehouse_name')->nullable()->change();
            $table->integer('nm_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropColumn('income_id');
            $table->string('number')->nullable(false)->change();
            $table->string('date')->nullable(false)->change();
            $table->string('last_change_date')->nullable(false)->change();
            $table->string('supplier_article')->nullable(false)->change();
            $table->string('tech_size')->nullable(false)->change();
            $table->integer('barcode')->nullable(false)->change();
            $table->integer('quantity')->nullable(false)->change();
            $table->string('total_price')->nullable(false)->change();
            $table->string('date_close')->nullable(false)->change();
            $table->string('warehouse_name')->nullable(false)->change();
            $table->integer('nm_id')->nullable(false)->change();
        });
    }
};
