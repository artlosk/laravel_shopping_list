@extends('layouts.admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-user-cog mr-2"></i>
            Настройки пользователей
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.user-settings.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Добавить настройки
            </a>
        </div>
    </div>
@endsection

@section('admin_content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Список настроек
            </h3>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Фильтры и поиск --}}
            <div class="mb-3">
                <form method="GET" action="{{ route('backend.user-settings.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="user_id" class="form-label">Пользователь</label>
                        <select class="form-control" id="user_id" name="user_id">
                            <option value="">Все пользователи</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="currency_code" class="form-label">Валюта</label>
                        <select class="form-control" id="currency_code" name="currency_code">
                            <option value="">Все валюты</option>
                            @foreach($currencies as $currency)
                                <option
                                    value="{{ $currency->code }}" {{ request('currency_code') === $currency->code ? 'selected' : '' }}>
                                    {{ $currency->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="theme_mode" class="form-label">Тема</label>
                        <select class="form-control" id="theme_mode" name="theme_mode">
                            <option value="">Все темы</option>
                            <option value="light" {{ request('theme_mode') === 'light' ? 'selected' : '' }}>Светлая
                            </option>
                            <option value="dark" {{ request('theme_mode') === 'dark' ? 'selected' : '' }}>Темная
                            </option>
                            <option value="system" {{ request('theme_mode') === 'system' ? 'selected' : '' }}>
                                Системная
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Применить
                        </button>
                        @if(request('user_id') || request('currency_code') || request('theme_mode'))
                            <a href="{{ route('backend.user-settings.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Сбросить
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                    <tr>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'id', 'direction' => request('direction') === 'asc' && request('sort') === 'id' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-hashtag mr-1"></i> ID
                                @if(request('sort') === 'id')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-user mr-1"></i> Пользователь</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'currency_code', 'direction' => request('direction') === 'asc' && request('sort') === 'currency_code' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-coins mr-1"></i> Валюта
                                @if(request('sort') === 'currency_code')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'language_code', 'direction' => request('direction') === 'asc' && request('sort') === 'language_code' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-language mr-1"></i> Язык
                                @if(request('sort') === 'language_code')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'theme_mode', 'direction' => request('direction') === 'asc' && request('sort') === 'theme_mode' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-palette mr-1"></i> Тема
                                @if(request('sort') === 'theme_mode')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-bell mr-1"></i> Уведомления</th>
                        <th><i class="fas fa-camera mr-1"></i> Сканирований</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => request('direction') === 'asc' && request('sort') === 'created_at' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-calendar mr-1"></i> Создано
                                @if(request('sort') === 'created_at' || !request('sort'))
                                    <i class="fas fa-sort-{{ (request('direction') === 'asc' && request('sort') === 'created_at') ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-cogs mr-1"></i> Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($userSettings as $setting)
                        <tr>
                            <td>{{ $setting->id }}</td>
                            <td>
                                <span
                                    class="badge bg-info">{{ $setting->user->name ?? 'Пользователь #' . $setting->user_id }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $setting->currency_code }}</span>
                                @if($setting->currency)
                                    <small class="text-muted">({{ $setting->currency->name }})</small>
                                @endif
                            </td>
                            <td>{{ $setting->language_code }}</td>
                            <td>
                                @switch($setting->theme_mode)
                                    @case('light')
                                        <span class="badge bg-light text-dark">Светлая</span>
                                        @break
                                    @case('dark')
                                        <span class="badge bg-dark">Темная</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">Системная</span>
                                @endswitch
                            </td>
                            <td>
                                @if($setting->notifications_enabled)
                                    <span class="badge bg-success">Включены</span>
                                @else
                                    <span class="badge bg-danger">Отключены</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $setting->scan_count }}</span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $setting->created_at->format('d.m.Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('backend.user-settings.show', $setting) }}"
                                       class="btn btn-outline-info btn-sm"
                                       title="Просмотр">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('backend.user-settings.edit', $setting) }}"
                                       class="btn btn-outline-warning btn-sm"
                                       title="Редактировать">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('backend.user-settings.destroy', $setting) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Вы уверены, что хотите удалить эти настройки?')"
                                                title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <br>
                                Настройки пользователей не найдены
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($userSettings->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $userSettings->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
