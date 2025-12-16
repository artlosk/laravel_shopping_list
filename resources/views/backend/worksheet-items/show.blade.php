@extends('layouts.admin')

@section('title', 'Просмотр товара')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-eye mr-2"></i>
            Просмотр товара
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.worksheet-items.index') }}" class="btn btn-outline-secondary btn-sm">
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
                        <h3 class="card-title">{{ $worksheetItem->name }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">ID:</th>
                                        <td>{{ $worksheetItem->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Название:</th>
                                        <td><strong>{{ $worksheetItem->name }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Количество:</th>
                                        <td>{{ $worksheetItem->quantity }}</td>
                                    </tr>
                                    <tr>
                                        <th>Цена:</th>
                                        <td>
                                            @if($worksheetItem->price)
                                                {{ number_format($worksheetItem->price, 2) }}
                                            @else
                                                <span class="text-muted">Не указана</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Общая сумма:</th>
                                        <td>
                                            @if($worksheetItem->price)
                                                <strong>{{ number_format($worksheetItem->getTotalPrice(), 2) }}</strong>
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
                                        <th width="30%">Статус:</th>
                                        <td>
                                            @if($worksheetItem->is_buy)
                                                <span class="badge badge-success">Куплен</span>
                                            @else
                                                <span class="badge badge-warning">Не куплен</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Список покупок:</th>
                                        <td>
                                            <a href="{{ route('backend.worksheets.show', $worksheetItem->worksheet) }}"
                                               class="text-decoration-none">
                                                {{ $worksheetItem->worksheet->title }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Пользователь:</th>
                                        <td>
                                            <a href="#" class="text-decoration-none">
                                                {{ $worksheetItem->user->name ?? 'Пользователь #' . $worksheetItem->user_id }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Создан:</th>
                                        <td>{{ $worksheetItem->created_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Обновлен:</th>
                                        <td>{{ $worksheetItem->updated_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
