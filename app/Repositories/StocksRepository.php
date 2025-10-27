<?php

namespace App\Repositories;

use App\Models\Stock;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StocksRepository
{

    public function upsertStocks(Collection $items): int
    {
        $mapped = collect($items)->map(function ($item) {
            return [
                'date' => (string)$item['date'] ?? null,
                'last_change_date' => (string)$item['last_change_date'] ?? null,
                'supplier_article' => (string)$item['supplier_article'] ?? null,
                'tech_size' => (string)$item['tech_size'] ?? null,
                'barcode' => (int)$item['barcode'] ?? null,   // Не может быть null
                'quantity' => (int)$item['quantity'] ?? null,   // Не может быть null
                'is_supply' => (boolean)$item['is_supply'] ?? null,
                'is_realization' => (boolean)$item['is_realization'] ?? null,
                'quantity_full' => (int)$item['quantity_full'] ?? null,
                'warehouse_name' => (string)$item['warehouse_name'] ?? null,
                'in_way_to_client' => (int)$item['in_way_to_client'] ?? null,
                'in_way_from_client' => (int)$item['in_way_from_client'] ?? null,
                'nm_id' => (int)$item['nm_id'] ?? null, // Не может быть null
                'subject' => (string)$item['subject'] ?? null,
                'category' => (string)$item['category'] ?? null,
                'brand' => (string)$item['brand'] ?? null,
                'sc_code' => (int)$item['sc_code'] ?? null,
                'price' => (string)$item['price'] ?? null,  // Не может быть null
                'discount' => (string)$item['discount'] ?? null,  // Не может быть null

            ];
        })->toArray();
//        Stock::upsert($mapped, ['sc_code'], [
//              "date",
//              "last_change_date",
//              "supplier_article",
//              "tech_size",
//              "barcode",
//              "quantity",
//              "is_supply",
//              "is_realization",
//              "quantity_full",
//              "warehouse_name",
//              "in_way_to_client",
//              "in_way_from_client",
//              "nm_id",
//              "subject",
//              "category",
//              "brand",
//              "price",
//              "discount"
//        ]);

//        DB::listen(fn($q) => dump($q->sql, $q->bindings));
//        dd(count($mapped), $mapped[0] ?? null);

        DB::table('stocks')->insert($mapped);
//        Stock::insert($mapped);
        return count($mapped);
    }

}
