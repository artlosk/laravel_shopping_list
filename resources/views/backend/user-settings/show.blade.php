@extends('layouts.admin')

@section('title', 'Просмотр настроек пользователя')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-eye mr-2"></i>
            Просмотр настроек пользователя
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.user-settings.index') }}" class="btn btn-outline-secondary btn-sm">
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
                        <h3 class="card-title">Настройки пользователя</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">ID:</th>
                                        <td>{{ $userSetting->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Пользователь:</th>
                                        <td>
                                            <a href="#" class="text-decoration-none">
                                                {{ $userSetting->user->name ?? 'Пользователь #' . $userSetting->user_id }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Валюта:</th>
                                        <td>
                                            <span class="badge badge-info">{{ $userSetting->currency_code }}</span>
                                            @if($userSetting->currency)
                                                <small class="text-muted">({{ $userSetting->currency->name }})</small>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Язык:</th>
                                        <td>{{ $userSetting->language_code }}</td>
                                    </tr>
                                    <tr>
                                        <th>Тема:</th>
                                        <td>
                                            @switch($userSetting->theme_mode)
                                                @case('light')
                                                    <span class="badge badge-light">Светлая</span>
                                                    @break
                                                @case('dark')
                                                    <span class="badge badge-dark">Темная</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-secondary">Системная</span>
                                            @endswitch
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="30%">Уведомления:</th>
                                        <td>
                                            @if($userSetting->notifications_enabled)
                                                <span class="badge badge-success">Включены</span>
                                            @else
                                                <span class="badge badge-danger">Отключены</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Сканирований за день:</th>
                                        <td><span class="badge badge-info">{{ $userSetting->scan_count }}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Последнее сканирование:</th>
                                        <td>
                                            @if($userSetting->last_scan_date)
                                                {{ $userSetting->last_scan_date->format('d.m.Y') }}
                                            @else
                                                <span class="text-muted">Никогда</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Создано:</th>
                                        <td>{{ $userSetting->created_at->format('d.m.Y H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Обновлено:</th>
                                        <td>{{ $userSetting->updated_at->format('d.m.Y H:i:s') }}</td>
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
