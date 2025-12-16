@extends('layouts.admin')

@section('title', 'Просмотр валюты')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-eye mr-2"></i>
            Просмотр валюты
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.currencies.index') }}" class="btn btn-outline-secondary btn-sm">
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
                        <h3 class="card-title">Информация о валюте: {{ $currency->name }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">ID:</th>
                                        <td>{{ $currency->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Код валюты:</th>
                                        <td><span class="badge badge-info">{{ $currency->code }}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Название:</th>
                                        <td>{{ $currency->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Символ:</th>
                                        <td>{{ $currency->symbol }}</td>
                                    </tr>
                                    <tr>
                                        <th>Знаков после запятой:</th>
                                        <td>{{ $currency->decimal_places }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">Создано:</th>
                                        <td>{{ $currency->created_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Обновлено:</th>
                                        <td>{{ $currency->updated_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Используется в настройках:</th>
                                        <td>
                                            @if($currency->userSettings()->count() > 0)
                                                <span class="badge badge-success">{{ $currency->userSettings()->count() }} пользователей</span>
                                            @else
                                                <span class="badge badge-secondary">Не используется</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if($currency->userSettings()->count() > 0)
                            <div class="row mt-4">
                                <div class="col-12">
                                    <h5>Пользователи, использующие эту валюту:</h5>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                            <tr>
                                                <th>ID пользователя</th>
                                                <th>Язык</th>
                                                <th>Тема</th>
                                                <th>Уведомления</th>
                                                <th>Сканирований за день</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($currency->userSettings as $setting)
                                                <tr>
                                                    <td>{{ $setting->user_id }}</td>
                                                    <td>{{ $setting->language_code }}</td>
                                                    <td>{{ $setting->theme_mode }}</td>
                                                    <td>
                                                        @if($setting->notifications_enabled)
                                                            <span class="badge badge-success">Включены</span>
                                                        @else
                                                            <span class="badge badge-danger">Отключены</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $setting->scan_count }}</td>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
