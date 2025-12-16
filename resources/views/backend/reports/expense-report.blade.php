@extends('layouts.admin')

@section('title', 'Отчет о тратах')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-chart-line mr-2"></i>
            Отчет о тратах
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
            <form method="GET" action="{{ route('backend.reports.expense-report') }}">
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
                        <a href="{{ route('backend.reports.expense-report') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Сбросить
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Общая сумма трат</h5>
                    <h2>{{ number_format($report['totalExpenses'], 2) }} ₽</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Количество списков</h5>
                    <h2>{{ $report['count'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Средний чек</h5>
                    <h2>{{ $report['count'] > 0 ? number_format($report['totalExpenses'] / $report['count'], 2) : 0 }}
                        ₽</h2>
                </div>
            </div>
        </div>
    </div>

    @if($report['worksheets']->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line mr-2"></i>
                    График трат по датам
                </h3>
            </div>
            <div class="card-body">
                <div id="expenseChart" style="height: 400px;"></div>
            </div>
        </div>
    @endif

    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Списки покупок
            </h3>
        </div>
        <div class="card-body">
            @if($report['worksheets']->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                        <tr>
                            <th>Название</th>
                            <th>Сумма</th>
                            <th>Статус</th>
                            <th>Дата обновления</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($report['worksheets'] as $worksheet)
                            <tr>
                                <td>{{ $worksheet->title }}</td>
                                <td><strong>{{ number_format($worksheet->total_sum ?? 0, 2) }} ₽</strong></td>
                                <td>
                                    <span
                                        class="badge bg-{{ $worksheet->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ $worksheet->status === 'active' ? 'Активный' : 'Завершен' }}
                                    </span>
                                </td>
                                <td>{{ $worksheet->updated_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Нет данных за выбранный период</p>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    @if($report['worksheets']->count() > 0)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Группируем данные по датам
                const expensesByDate = @json($report['worksheets']->groupBy(function($worksheet) {
        return $worksheet->updated_at->format('Y-m-d');
    })->map(function($worksheets) {
        return $worksheets->sum('total_sum');
    }));

                const dates = Object.keys(expensesByDate).sort();
                const amounts = dates.map(date => expensesByDate[date]);

                Highcharts.chart('expenseChart', {
                    chart: {
                        type: 'line'
                    },
                    title: {
                        text: 'Динамика трат по датам'
                    },
                    xAxis: {
                        categories: dates,
                        title: {
                            text: 'Дата'
                        }
                    },
                    yAxis: {
                        title: {
                            text: 'Сумма (₽)'
                        }
                    },
                    series: [{
                        name: 'Сумма трат',
                        data: amounts,
                        color: '#007bff'
                    }],
                    tooltip: {
                        formatter: function () {
                            return '<b>' + this.x + '</b><br/>' +
                                this.series.name + ': <b>' + this.y.toFixed(2) + ' ₽</b>';
                        }
                    }
                });
            });
        </script>
    @endif
@stop

