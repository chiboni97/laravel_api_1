<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\Sale;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrdersRepository
{

    public function upsertOrders(Collection $items): int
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
                'discount_percent' => (int)$item['discount_percent'] ?? null,
                'warehouse_name' => (string)$item['warehouse_name'] ?? null,
                'oblast' => (string)$item['oblast'] ?? null,
                'income_id' => (int)$item['income_id'] ?? null,
                'odid' => (int)$item['odid'] ?? null, // Не может быть null
                'nm_id' => (int)$item['nm_id'] ?? null, // Не может быть null
                'subject' => (string)$item['subject'] ?? null,
                'category' => (string)$item['category'] ?? null,
                'brand' => (string)$item['brand'] ?? null,
                'is_cancel' => (boolean)$item['is_cancel'] ?? null,  // Не может быть null
                'cancel_dt' => (int)$item['cancel_dt'] ?? null,  // Не может быть null

            ];
        })->toArray();

//        Order::upsert($mapped, ['odid'], [
//            'g_number',
//            'date',
//            'last_change_date',
//            'supplier_article',
//            'tech_size',
//            'barcode',
//            'total_price',
//            'discount_percent',
//            'warehouse_name',
//            'oblast',
//            'income_id',
//            'nm_id',
//            'subject',
//            'category',
//            'brand',
//            'is_cancel',
//            'cancel_dt',
//        ]);

//        DB::listen(fn($q) => dump($q->sql, $q->bindings));
//        dd(count($mapped), $mapped[0] ?? null);
        DB::table('orders')->insert($mapped);
//        Order::insert($mapped);
        return count($mapped);
    }

}
