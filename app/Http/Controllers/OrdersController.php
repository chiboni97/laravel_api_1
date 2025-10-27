<?php

namespace App\Http\Controllers;

use App\Services\OrdersApiService;
use App\Services\SalesApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function requestOrders(Request $request, OrdersApiService $service): JsonResponse
    {
        $dateFrom = $request->input('dateFrom');
        $dateTo   = $request->input('dateTo');
        $limit    = $request->input('limit', 20);

        $request->validate([
            'dateFrom' => 'required|date',
            'dateTo'   => 'required|date|after_or_equal:dateFrom',
            'limit'    => 'integer|min:1|max:1000',
        ]);

        $count = $service->requestOrders($dateFrom, $dateTo, (int)$limit);
        return response()->json([
            'status' => 'ok',
            'saved'  => $count,
        ]);
    }
}
