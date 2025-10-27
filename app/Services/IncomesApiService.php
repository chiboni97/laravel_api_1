<?php

namespace App\Services;

use App\Repositories\IncomesRepository;
use App\Repositories\OrdersRepository;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IncomesApiService
{

    protected IncomesRepository $repository;

    public function __construct(IncomesRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Реализуем запрос к АПИ
     *
     */
    public function requestIncomes(string $dateFrom, string $dateTo, int $limit = 20): int
    {
        $url = env('API_URL') . '/incomes';
        $page       = 1;
        $totalSaved = 0;

        try {
            do {
                $response = Http::timeout(15)
                    ->retry(3, 1000)
                    ->get($url, [
                        'dateFrom' => $dateFrom,
                        'dateTo'   => $dateTo,
                        'page'     => $page,
                        'limit'    => $limit,
                        'key'      => env('API_KEY'),
                    ]);
                if ($response->failed()) {
                    throw new Exception("Request failed, page {$page}, status: " . $response->status());
                }

                $json     = $response->json();
                $data     = $json['data'] ?? [];
                $meta     = $json['meta'] ?? null;
                $collection = collect($data);
                if ($collection->isEmpty()) {
                    break;
                }
                $saved = $this->repository->upsertIncomes($collection);
                $totalSaved += $saved;

                if (isset($meta['current_page'], $meta['last_page'])) {
                    $hasMore = $meta['current_page'] < $meta['last_page'];
                } else {
                    $hasMore = count($data) === $limit;
                }

                $page++;
            } while ($hasMore);

        } catch (Exception $e) {
            Log::error("Sales API sync error: " . $e->getMessage());
        }

        return $totalSaved;
    }

}
