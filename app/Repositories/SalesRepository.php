<?php

namespace App\Repositories;

use App\Models\Sale;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;


class SalesRepository
{
    /**
     * Сохраняет пачку записей (upsert).
     *
     * @param \Illuminate\Support\Collection $items
     * @return int количество сохранённых
     */
    public function upsertSales(Collection $items): int
    {
        $mapped = collect($items)->map(function ($item) {
            return [
                'g_number' => (string)$item['g_number'] ?? null,
                'date' => (string)$item['date'] ?? null,
                'last_change_date' => (string)$item['last_change_date'] ?? null,
                'supplier_article' => (string)$item['supplier_article'] ?? null,
                'tech_size' => (string)$item['tech_size'] ?? null,
                'barcode' => (int)$item['barcode'] ?? null,   // Не может быть null
                'total_price' => (string)$item['total_price'] ?? null,
                'discount_percent' => (string)$item['discount_percent'] ?? null,
                'is_supply' => (bool)$item['is_supply'] ?? null,
                'is_realization' => (bool)$item['is_realization'] ?? null,
                'promo_code_discount' => (bool)$item['promo_code_discount'] ?? null, // Пока лишний ПРОВЕРИТЬ
                'warehouse_name' => (string)$item['warehouse_name'] ?? null,
                'country_name' => (string)$item['country_name'] ?? null,
                'oblast_okrug_name' => (string)$item['oblast_okrug_name'] ?? null,
                'region_name' => (string)$item['region_name'] ?? null,
                'income_id' => (int)$item['income_id'] ?? null,
                'sale_id' => (string)$item['sale_id'] ?? null,
                'odid' => (int)$item['odid'] ?? null, // Не может быть null
                'spp' => (string)$item['spp'] ?? null,
                'for_pay' => (string)$item['for_pay'] ?? null,   // Пока лишний ПРОВЕРИТЬ
                'finished_price' => (string)$item['finished_price'] ?? null,
                'price_with_disc' => (string)$item['price_with_disc'] ?? null,
                'nm_id' => (int)$item['nm_id'] ?? null,   // Не может быть null
                'subject' => (string)$item['subject'] ?? null,
                'category' => (string)$item['category'] ?? null,
                'brand' => (string)$item['brand'] ?? null,
                'is_storno' => (int)$item['is_storno'] ?? null,  // Не может быть null

            ];
        })->toArray();

        Sale::upsert($mapped, ['sale_id'], [
            'g_number',
            'date',
            'last_change_date',
            'supplier_article',
            'tech_size',
            'barcode',
            'total_price',
            'discount_percent',
            'is_supply',
            'is_realization',
            'promo_code_discount',
            'warehouse_name',
            'country_name',
            'oblast_okrug_name',
            'region_name',
            'income_id',
            'odid',
            'spp',
            'for_pay',
            'finished_price',
            'price_with_disc',
            'nm_id',
            'subject',
            'category',
            'brand',
            'is_storno',
        ]);

//        DB::table('sales')->insert($mapped);
        return count($mapped);
    }

}
