@extends('layouts.admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-coins mr-2"></i>
            Валюты
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.currencies.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Добавить валюту
            </a>
        </div>
    </div>
@endsection

@section('admin_content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Список валют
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
                <form method="GET" action="{{ route('backend.currencies.index') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Поиск</label>
                        <input type="text" class="form-control" id="search" name="search"
                               value="{{ request('search') }}" placeholder="Код, название или символ">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Применить
                        </button>
                        @if(request('search'))
                            <a href="{{ route('backend.currencies.index') }}" class="btn btn-secondary">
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
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'code', 'direction' => request('direction') === 'asc' && request('sort') === 'code' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-code mr-1"></i> Код
                                @if(request('sort') === 'code' || !request('sort'))
                                    <i class="fas fa-sort-{{ (request('direction') === 'asc' || !request('direction')) ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => request('direction') === 'asc' && request('sort') === 'name' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-heading mr-1"></i> Название
                                @if(request('sort') === 'name')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'symbol', 'direction' => request('direction') === 'asc' && request('sort') === 'symbol' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-ruble-sign mr-1"></i> Символ
                                @if(request('sort') === 'symbol')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'decimal_places', 'direction' => request('direction') === 'asc' && request('sort') === 'decimal_places' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-calculator mr-1"></i> Знаков после запятой
                                @if(request('sort') === 'decimal_places')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => request('direction') === 'asc' && request('sort') === 'created_at' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-calendar mr-1"></i> Создано
                                @if(request('sort') === 'created_at')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-cogs mr-1"></i> Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($currencies as $currency)
                        <tr>
                            <td>{{ $currency->id }}</td>
                            <td>
                                <span class="badge bg-info">{{ $currency->code }}</span>
                            </td>
                            <td>
                                <a href="{{ route('backend.currencies.show', $currency) }}"
                                   class="text-decoration-none">
                                    {{ $currency->name }}
                                </a>
                            </td>
                            <td>{{ $currency->symbol }}</td>
                            <td>{{ $currency->decimal_places }}</td>
                            <td>
                                <small class="text-muted">
                                    {{ $currency->created_at->format('d.m.Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('backend.currencies.show', $currency) }}"
                                       class="btn btn-outline-info btn-sm"
                                       title="Просмотр">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('backend.currencies.edit', $currency) }}"
                                       class="btn btn-outline-warning btn-sm"
                                       title="Редактировать">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('backend.currencies.destroy', $currency) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Вы уверены, что хотите удалить эту валюту?')"
                                                title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <br>
                                Валюты не найдены
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($currencies->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $currencies->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
