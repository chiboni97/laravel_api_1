<?php

namespace App\Http\Controllers;

use App\Services\OrdersApiService;
use App\Services\StocksApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StocksController extends Controller
{
    public function requestStocks(Request $request, StocksApiService $service): JsonResponse
    {
        $dateFrom = $request->input('dateFrom');
        $limit    = $request->input('limit', 20);

        $request->validate([
            'dateFrom' => 'required|date',
            'limit'    => 'integer|min:1|max:1000',
        ]);

        $count = $service->requestStocks($dateFrom, (int)$limit);
        return response()->json([
            'status' => 'ok',
            'saved'  => $count,
        ]);
    }
}
