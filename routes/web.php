<?php

use App\Http\Controllers\IncomesController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StocksController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/about', function ()
//{
//    return view('about');
//});

Route::get('/panel', function ()
{
    return view('panel/panel');
});

Route::get('/about', [PageController::class, 'about']);

//Route::get('/panel', [PanelController::class, 'index'])->name('sales.index');
//Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
//Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');
//Route::get('/stocks', [StocksController::class, 'index'])->name('stocks.index');
//Route::get('/incomes', [IncomesController::class, 'index'])->name('incomes.index');

Route::get('/save-sales', [SalesController::class, 'requestSales'])->name('save-sales.requestSales');
Route::get('/save-orders', [OrdersController::class, 'requestOrders'])->name('save-orders.requestOrders');
Route::get('/save-stocks', [StocksController::class, 'requestStocks'])->name('save-stocks.requestStocks');
Route::get('/save-incomes', [IncomesController::class, 'requestIncomes'])->name('save-incomes.requestIncomes');
