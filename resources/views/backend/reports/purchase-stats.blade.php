@extends('layouts.admin')

@section('title', 'Статистика покупок')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-chart-bar mr-2"></i>
            Статистика покупок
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
            <form method="GET" action="{{ route('backend.reports.purchase-stats') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label for="user_id">Пользователь</label>
                        <select name="user_id" id="user_id" class="form-control">
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $selectedUserId == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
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
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Применить
                        </button>
                        <a href="{{ route('backend.reports.purchase-stats') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Сбросить
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Всего покупок</h5>
                    <h2>{{ $stats['totalPurchases'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Общая сумма</h5>
                    <h2>{{ number_format($stats['totalAmount'], 2) }} ₽</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Средний чек</h5>
                    <h2>{{ number_format($stats['averageCheck'], 2) }} ₽</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5>Максимальный чек</h5>
                    <h2>{{ number_format($stats['maxCheck'], 2) }} ₽</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-bar mr-2"></i>
                Визуализация статистики
            </h3>
        </div>
        <div class="card-body">
            <div id="statsChart" style="height: 400px;"></div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-calendar-alt mr-2"></i>
                Период активности
            </h3>
        </div>
        <div class="card-body">
            <p class="mb-0">{{ $stats['activityPeriod'] }}</p>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Highcharts.chart('statsChart', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Статистика покупок'
                },
                xAxis: {
                    categories: ['Покупки', 'Сумма (₽)', 'Средний чек (₽)', 'Макс. чек (₽)']
                },
                yAxis: {
                    title: {
                        text: 'Значение'
                    }
                },
                series: [{
                    name: 'Статистика',
                    data: [
                        {{ $stats['totalPurchases'] }},
                        {{ round($stats['totalAmount'], 2) }},
                        {{ round($stats['averageCheck'], 2) }},
                        {{ round($stats['maxCheck'], 2) }}
                    ],
                    colorByPoint: true,
                    colors: ['#007bff', '#28a745', '#17a2b8', '#ffc107']
                }],
                tooltip: {
                    formatter: function () {
                        if (this.x === 'Покупки') {
                            return '<b>' + this.x + '</b>: <b>' + this.y + '</b>';
                        } else {
                            return '<b>' + this.x + '</b>: <b>' + this.y.toFixed(2) + ' ₽</b>';
                        }
                    }
                }
            });
        });
    </script>
@endsection

