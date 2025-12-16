@extends('layouts.admin')

@section('title', 'Просмотр списка покупок')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-eye mr-2"></i>
            Просмотр списка покупок
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.worksheets.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Назад к списку
            </a>
        </div>
    </div>
@stop

@section('admin_content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $worksheet->title }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">ID:</th>
                                        <td>{{ $worksheet->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Пользователь:</th>
                                        <td>
                                            <a href="#" class="text-decoration-none">
                                                {{ $worksheet->user->name ?? 'Пользователь #' . $worksheet->user_id }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Статус:</th>
                                        <td>
                                            @if($worksheet->status === 'active')
                                                <span class="badge bg-success">Активный</span>
                                            @else
                                                <span class="badge bg-secondary">Завершен</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Общая сумма:</th>
                                        <td>
                                            @if($worksheet->total_sum)
                                                <strong>{{ number_format($worksheet->total_sum, 2) }}</strong>
                                                @if($worksheet->is_manual_total)
                                                    <small class="text-muted">(ручная)</small>
                                                @endif
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">Создан:</th>
                                        <td>{{ $worksheet->created_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Обновлен:</th>
                                        <td>{{ $worksheet->updated_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Товаров в списке:</th>
                                        <td><span class="badge bg-info">{{ $worksheet->items->count() }}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Куплено товаров:</th>
                                        <td>
                                        <span class="badge bg-success">
                                            {{ $worksheet->items->where('is_buy', true)->count() }}
                                        </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($worksheet->items->count() > 0)
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h3 class="card-title">
                                        <i class="fas fa-shopping-basket mr-2"></i>
                                        Товары в списке
                                    </h3>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                            <tr>
                                                <th>
                                                    <i class="fas fa-tag mr-1"></i>
                                                    Название
                                                </th>
                                                <th>
                                                    <i class="fas fa-sort-numeric-up mr-1"></i>
                                                    Количество
                                                </th>
                                                <th>
                                                    <i class="fas fa-dollar-sign mr-1"></i>
                                                    Цена
                                                </th>
                                                <th>
                                                    <i class="fas fa-calculator mr-1"></i>
                                                    Сумма
                                                </th>
                                                <th>
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                    Статус
                                                </th>
                                                <th>
                                                    <i class="fas fa-cog mr-1"></i>
                                                    Действия
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($worksheet->items as $item)
                                                <tr class="{{ $item->is_buy ? 'table-success' : 'table-light' }}">
                                                    <td>
                                                        <strong>{{ $item->name }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-secondary">{{ $item->quantity }}</span>
                                                    </td>
                                                    <td>
                                                        @if($item->price)
                                                            <span class="text-primary">
                                                                {{ number_format($item->price, 2) }} ₽
                                                            </span>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($item->price)
                                                            <strong class="text-success">
                                                                {{ number_format($item->getTotalPrice(), 2) }} ₽
                                                            </strong>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($item->is_buy)
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check mr-1"></i>Куплен
                                                            </span>
                                                        @else
                                                            <span class="badge bg-warning text-dark">
                                                                <i class="fas fa-clock mr-1"></i>Не куплен
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('backend.worksheet-items.edit', $item) }}"
                                                           class="btn btn-sm btn-outline-primary"
                                                           title="Редактировать">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-info mt-4">
                                <i class="fas fa-info-circle mr-2"></i>
                                В этом списке пока нет товаров.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
