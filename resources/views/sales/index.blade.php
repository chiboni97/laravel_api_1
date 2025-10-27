
    <div class="container">
        <h1>Продажи (из API)</h1>

        @if (empty($sales))
            <p>Данные не получены. Проверьте API.</p>
        @else
            <table class="table table-striped">  <!-- Bootstrap классы для стиля, если используешь BS -->
                <thead>
                <tr>
                    <th>g_number</th>
                    <th>date</th>
                    <th>last_change_date</th>
                    <th>supplier_article</th>
                    <th>tech_size</th>
                    <th>barcode</th>
                    <th>total_price</th>
                    <th>discount_percent</th>
                    <th>is_supply</th>
                    <th>is_realization</th>
                    <th>promo_code_discount</th>
                    <th>warehouse_name</th>
                    <th>country_name</th>
                    <th>oblast_okrug_name</th>
                    <th>region_name</th>
                    <th>income_id</th>
                    <th>sale_id</th>
                    <th>odid</th>
                    <th>spp</th>
                    <th>for_pay</th>
                    <th>finished_price</th>
                    <th>price_with_disc</th>
                    <th>nm_id</th>
                    <th>subject</th>
                    <th>category</th>
                    <th>brand</th>
                    <th>is_storno</th>
                </tr>
                </thead>
                <tbody style="border: #2b81af">
                @foreach ($sales['data'] as $sale)  <!-- Предполагаем, что $sales — массив объектов/ассоциативных массивов -->
                <tr>
                    <td>{{ $sale['g_number'] ?? 'N/A' }}</td>
                    <td>{{ $sale['date'] ?? 'N/A' }}</td>
                    <td>{{ $sale['last_change_date'] ?? 'N/A' }}</td>
                    <td>{{ $sale['supplier_article'] ?? 'N/A' }}</td>
                    <td>{{ $sale['tech_size'] ?? 'N/A' }}</td>
                    <td>{{ $sale['barcode'] ?? 'N/A' }}</td>
                    <td>{{ $sale['total_price'] ?? 'N/A' }}</td>
                    <td>{{ $sale['discount_percent'] ?? 'N/A' }}</td>
                    <td>{{ $sale['is_supply'] ?? 'N/A' }}</td>
                    <td>{{ $sale['is_realization'] ?? 'N/A' }}</td>
                    <td>{{ $sale['promo_code_discount'] ?? 'N/A' }}</td>
                    <td>{{ $sale['warehouse_name'] ?? 'N/A' }}</td>
                    <td>{{ $sale['country_name'] ?? 'N/A' }}</td>
                    <td>{{ $sale['oblast_okrug_name'] ?? 'N/A' }}</td>
                    <td>{{ $sale['region_name'] ?? 'N/A' }}</td>
                    <td>{{ $sale['income_id'] ?? 'N/A' }}</td>
                    <td>{{ $sale['sale_id'] ?? 'N/A' }}</td>
                    <td>{{ $sale['odid'] ?? 'N/A' }}</td>
                    <td>{{ $sale['spp'] ?? 'N/A' }}</td>
                    <td>{{ $sale['for_pay'] ?? 'N/A' }}</td>
                    <td>{{ $sale['finished_price'] ?? 'N/A' }}</td>
                    <td>{{ $sale['price_with_disc'] ?? 'N/A' }}</td>
                    <td>{{ $sale['nm_id'] ?? 'N/A' }}</td>
                    <td>{{ $sale['subject'] ?? 'N/A' }}</td>
                    <td>{{ $sale['category'] ?? 'N/A' }}</td>
                    <td>{{ $sale['brand'] ?? 'N/A' }}</td>
                    <td>{{ $sale['is_storno'] ?? 'N/A' }}</td>
                </tr>

                @endforeach

                </tbody>

            </table>

            <!-- Пагинация, если API её возвращает -->
            @if (isset($sales['meta']))
                <div class="pagination">
                    @foreach($sales['meta']['links'] as $link)
                        <a href="http://109.73.206.144:6969/api/sales?page=<?=(int) $link['label']?>">
                            <?=(int) $link['label']?>
                        </a>
                    @endforeach
                    <!-- Здесь ссылки на страницы, например, с Laravel Paginator -->
                </div>
            @endif
        @endif
    </div>

