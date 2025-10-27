<?php

namespace App\Repositories;

use App\Models\Income;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class IncomesRepository
{

    public function upsertIncomes(Collection $items): int
    {
        $mapped = collect($items)->map(function ($item) {
            return [
                'income_id' => (int)$item['income_id'] ?? null,
                'number' => (string)$item['number'] ?? null,
                'date' => (string)$item['date'] ?? null,
                'last_change_date' => (string)$item['last_change_date'] ?? null,
                'supplier_article' => (string)$item['supplier_article'] ?? null,
                'tech_size' => (string)$item['tech_size'] ?? null,
                'barcode' => (int)$item['barcode'] ?? null,   // Не может быть null
                'quantity' => (int)$item['quantity'] ?? null,   // Не может быть null
                'total_price' => (string)$item['total_price'] ?? null,
                'date_close' => (string)$item['date_close'] ?? null,
                'warehouse_name' => (string)$item['warehouse_name'] ?? null,
                'nm_id' => (int)$item['nm_id'] ?? null, // Не может быть null
            ];
        })->toArray();
//        Income::upsert($mapped, ['income_id'], [
//            "number",
//            "date",
//            "last_change_date",
//            "supplier_article",
//            "tech_size",
//            "barcode",
//            "quantity",
//            "total_price",
//            "date_close",
//            "warehouse_name",
//            "nm_id"
//        ]);

//        DB::listen(fn($q) => dump($q->sql, $q->bindings));
//        dd(count($mapped), $mapped[0] ?? null);

        DB::table('incomes')->insert($mapped);
//        Income::insert($mapped);
        return count($mapped);
    }

}
