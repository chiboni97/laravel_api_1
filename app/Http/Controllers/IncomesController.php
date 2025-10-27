<?php

namespace App\Http\Controllers;

use App\Services\IncomesApiService;
use App\Services\StocksApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IncomesController extends Controller
{
    public function requestIncomes(Request $request, IncomesApiService $service): JsonResponse
    {
        $dateFrom = $request->input('dateFrom');
        $dateTo   = $request->input('dateTo');
        $limit    = $request->input('limit', 20);

        $request->validate([
            'dateFrom' => 'required|date',
            'dateTo'   => 'required|date|after_or_equal:dateFrom',
            'limit'    => 'integer|min:1|max:1000',
        ]);

        $count = $service->requestIncomes($dateFrom, $dateTo, (int)$limit);
        return response()->json([
            'status' => 'ok',
            'saved'  => $count,
        ]);
    }
}
