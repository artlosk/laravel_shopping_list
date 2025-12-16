@extends('layouts.admin')

@section('title', 'ТОП товаров')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-star mr-2"></i>
            ТОП товаров
            @if($selectedUser)
                <small class="text-muted">— {{ $selectedUser->name }}</small>
            @endif
        </h1>
    </div>
@endsection

@section('admin_content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-2"></i>
                Фильтр по датам
            </h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('backend.reports.top-products') }}">
                <div class="row">
                    <div class="col-md-2">
                        <label for="user_id">Пользователь</label>
                        <select name="user_id" id="user_id" class="form-control">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $selectedUserId == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="start_date">Начальная дата</label>
                        <input type="date" name="start_date" id="start_date" class="form-control"
                               value="{{ $startDate?->format('Y-m-d') ?? \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date">Конечная дата</label>
                        <input type="date" name="end_date" id="end_date" class="form-control"
                               value="{{ $endDate?->format('Y-m-d') ?? \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="limit">Лимит</label>
                        <input type="number" name="limit" id="limit" class="form-control"
                               value="{{ $limit }}" min="1" max="100">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Применить
                        </button>
                        <a href="{{ route('backend.reports.top-products') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Сбросить
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(count($topProducts) > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar mr-2"></i>
                    График ТОП товаров (по количеству)
                </h3>
            </div>
            <div class="card-body">
                <div id="topProductsChart" style="height: 400px;"></div>
            </div>
        </div>
    @endif

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                ТОП-{{ $limit }} товаров
            </h3>
        </div>
        <div class="card-body">
            @if(count($topProducts) > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Название товара</th>
                            <th>Общее количество</th>
                            <th>Количество покупок</th>
                            <th>Общая сумма</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($topProducts as $index => $product)
                            <tr>
                                <td><strong>{{ $index + 1 }}</strong></td>
                                <td>{{ $product['name'] }}</td>
                                <td>{{ number_format($product['totalQuantity'], 2) }}</td>
                                <td>{{ $product['purchaseCount'] }}</td>
                                <td><strong>{{ number_format($product['totalSpent'], 2) }} ₽</strong></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-star fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Нет данных за выбранный период</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    @if(count($topProducts) > 0)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const products = @json($topProducts);
                const categories = products.map(p => p.name);
                const quantities = products.map(p => p.totalQuantity);
                const spent = products.map(p => p.totalSpent);

                Highcharts.chart('topProductsChart', {
                    chart: {
                        type: 'bar'
                    },
                    title: {
                        text: 'ТОП-{{ $limit }} товаров по количеству'
                    },
                    xAxis: {
                        categories: categories,
                        title: {
                            text: 'Товары'
                        }
                    },
                    yAxis: [{
                        title: {
                            text: 'Количество'
                        }
                    }, {
                        title: {
                            text: 'Сумма (₽)'
                        },
                        opposite: true
                    }],
                    series: [{
                        name: 'Количество',
                        data: quantities,
                        color: '#007bff',
                        yAxis: 0
                    }, {
                        name: 'Потрачено (₽)',
                        data: spent,
                        color: '#28a745',
                        type: 'line',
                        yAxis: 1
                    }],
                    tooltip: {
                        shared: true,
                        formatter: function () {
                            let tooltip = '<b>' + this.x + '</b><br/>';
                            this.points.forEach(function (point) {
                                if (point.series.name === 'Потрачено (₽)') {
                                    tooltip += point.series.name + ': <b>' + point.y.toFixed(2) + ' ₽</b><br/>';
                                } else {
                                    tooltip += point.series.name + ': <b>' + point.y.toFixed(2) + '</b><br/>';
                                }
                            });
                            return tooltip;
                        }
                    },
                    plotOptions: {
                        bar: {
                            dataLabels: {
                                enabled: true,
                                formatter: function () {
                                    return this.y.toFixed(1);
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
@stop

