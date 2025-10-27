<?php

namespace App\Services;

use App\Repositories\OrdersRepository;
use App\Repositories\StocksRepository;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StocksApiService
{

    protected StocksRepository $repository;

    public function __construct(StocksRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Реализуем запрос к АПИ
     *
     */
    public function requestStocks(string $dateFrom, int $limit = 20): int
    {
        $url = env('API_URL') . '/stocks';
        $page       = 1;
        $totalSaved = 0;

        try {
            do {
                $response = Http::timeout(15)
                    ->retry(3, 1000)
                    ->get($url, [
                        'dateFrom' => $dateFrom,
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
                $saved = $this->repository->upsertStocks($collection);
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
