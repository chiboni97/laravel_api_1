<?php

namespace App\Http\Controllers;


use App\Services\SalesApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class SalesController extends Controller
{

    public function requestSales(Request $request, SalesApiService $service): JsonResponse
    {
        $dateFrom = $request->input('dateFrom');
        $dateTo   = $request->input('dateTo');
        $limit    = $request->input('limit', 20);

        $request->validate([
            'dateFrom' => 'required|date',
            'dateTo'   => 'required|date|after_or_equal:dateFrom',
            'limit'    => 'integer|min:1|max:1000',
        ]);

        $count = $service->requestSales($dateFrom, $dateTo, (int)$limit);
        return response()->json([
            'status' => 'ok',
            'saved'  => $count,
        ]);
    }



}
