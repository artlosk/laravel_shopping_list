@extends('layouts.admin')

@section('title', 'Редактировать настройки пользователя')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-edit mr-2"></i>
            Редактировать настройки пользователя
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.user-settings.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Назад к списку
            </a>
        </div>
    </div>
@endsection

@section('admin_content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-cog mr-2"></i>
                Редактировать настройки пользователя
            </h3>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Ошибки валидации:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <form action="{{ route('backend.user-settings.update', $userSetting) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Пользователь <span
                                    class="text-danger">*</span></label>
                            <select class="form-control @error('user_id') is-invalid @enderror" id="user_id"
                                    name="user_id" required>
                                <option value="">Выберите пользователя</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ old('user_id', $userSetting->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="currency_code" class="form-label">Валюта <span
                                    class="text-danger">*</span></label>
                            <select class="form-control @error('currency_code') is-invalid @enderror" id="currency_code"
                                    name="currency_code" required>
                                <option value="">Выберите валюту</option>
                                @foreach($currencies as $currency)
                                    <option value="{{ $currency->code }}"
                                        {{ old('currency_code', $userSetting->currency_code) == $currency->code ? 'selected' : '' }}>
                                        {{ $currency->code }} - {{ $currency->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('currency_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="language_code" class="form-label">Язык <span
                                    class="text-danger">*</span></label>
                            <select class="form-control @error('language_code') is-invalid @enderror" id="language_code"
                                    name="language_code" required>
                                <option
                                    value="ru" {{ old('language_code', $userSetting->language_code) == 'ru' ? 'selected' : '' }}>
                                    Русский
                                </option>
                                <option
                                    value="en" {{ old('language_code', $userSetting->language_code) == 'en' ? 'selected' : '' }}>
                                    English
                                </option>
                                <option
                                    value="ky" {{ old('language_code', $userSetting->language_code) == 'ky' ? 'selected' : '' }}>
                                    Кыргызча
                                </option>
                            </select>
                            @error('language_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="theme_mode" class="form-label">Тема <span class="text-danger">*</span></label>
                            <select class="form-control @error('theme_mode') is-invalid @enderror" id="theme_mode"
                                    name="theme_mode" required>
                                <option
                                    value="system" {{ old('theme_mode', $userSetting->theme_mode) == 'system' ? 'selected' : '' }}>
                                    Системная
                                </option>
                                <option
                                    value="light" {{ old('theme_mode', $userSetting->theme_mode) == 'light' ? 'selected' : '' }}>
                                    Светлая
                                </option>
                                <option
                                    value="dark" {{ old('theme_mode', $userSetting->theme_mode) == 'dark' ? 'selected' : '' }}>
                                    Темная
                                </option>
                            </select>
                            @error('theme_mode')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="scan_count" class="form-label">Сканирований за день</label>
                            <input type="number"
                                   class="form-control @error('scan_count') is-invalid @enderror"
                                   id="scan_count"
                                   name="scan_count"
                                   value="{{ old('scan_count', $userSetting->scan_count) }}"
                                   min="0"
                                   required>
                            @error('scan_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="last_scan_date" class="form-label">Дата последнего сканирования</label>
                            <input type="date"
                                   class="form-control @error('last_scan_date') is-invalid @enderror"
                                   id="last_scan_date"
                                   name="last_scan_date"
                                   value="{{ old('last_scan_date', $userSetting->last_scan_date?->format('Y-m-d')) }}">
                            @error('last_scan_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check mt-4">
                                <input type="checkbox"
                                       class="form-check-input @error('notifications_enabled') is-invalid @enderror"
                                       id="notifications_enabled"
                                       name="notifications_enabled"
                                       value="1"
                                    {{ old('notifications_enabled', $userSetting->notifications_enabled) ? 'checked' : '' }}>
                                <label class="form-check-label" for="notifications_enabled">
                                    Уведомления включены
                                </label>
                                @error('notifications_enabled')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    <a href="{{ route('backend.user-settings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
