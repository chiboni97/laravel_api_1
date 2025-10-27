<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    button {
        margin-bottom: 1em;
    }
    input {
        margin-bottom: 0.3em;
    }
</style>
<body class="bg-light">

<div class="container py-5 text-center">
    <h1 class="mb-4">Panel - requests</h1>

    @if(session('message'))
        <div class="alert alert-success w-50 mx-auto">
            {{ session('message') }}
        </div>
    @endif

    <div class="d-flex justify-content-center gap-3 flex-wrap">
        <form action="http://laravel_api_1.loc/save-sales?dateFrom=2025-10-01&dateTo=2025-10-02" method="GET">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg px-4">Sales</button><br>
            <input type="search" name="dateFrom" placeholder="dateFrom" value="<?= date('Y-m-d', strtotime('-2 day')) ?>"><br>
            <input type="search" name="dateTo" placeholder="dateTo" value="<?= date('Y-m-d', strtotime('-1 day')) ?>"><br>
        </form>

        <form action="http://laravel_api_1.loc/save-orders?dateFrom=2025-10-01&dateTo=2025-10-02" method="GET">
            @csrf
            <button type="submit" class="btn btn-success btn-lg px-4">Orders</button><br>
            <input type="search" name="dateFrom" placeholder="dateFrom" value="<?= date('Y-m-d', strtotime('-2 day')) ?>"><br>
            <input type="search" name="dateTo" placeholder="dateTo" value="<?= date('Y-m-d', strtotime('-1 day')) ?>"><br>
        </form>

        <form action="{{ route('save-stocks.requestStocks') }}" method="GET">
            @csrf
            <button type="submit" class="btn btn-warning btn-lg px-4 text-dark">Stocks</button><br>
            <input type="search" name="dateFrom" placeholder="dateFrom" value="<?= date('Y-m-d', strtotime('-1 day')) ?>">
        </form>

        <form action="http://109.73.206.144:6969/api/incomes?dateFrom=2025-10-01&dateTo=2025-10-02" method="GET">
            @csrf
            <button type="submit" class="btn btn-danger btn-lg px-4">Incomes</button><br>
            <input type="search" name="dateFrom" placeholder="dateFrom" value="<?= date('Y-m-d', strtotime('-2 day')) ?>"><br>
            <input type="search" name="dateTo" placeholder="dateTo" value="<?= date('Y-m-d', strtotime('-1 day')) ?>"><br>
        </form>
    </div>
</div>

<!-- Bootstrap JS (опционально, если нужны всплывашки, модалки и т.д.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
