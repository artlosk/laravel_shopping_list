@extends('layouts.admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-box mr-2"></i>
            Товары в списках покупок
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.worksheet-items.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Добавить товар
            </a>
        </div>
    </div>
@endsection

@section('admin_content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Список товаров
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
                <form method="GET" action="{{ route('backend.worksheet-items.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Поиск по названию</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Название товара">
                        </div>
                        <div class="col-md-2">
                            <label for="worksheet_id" class="form-label">Список покупок</label>
                            <select class="form-control" id="worksheet_id" name="worksheet_id">
                                <option value="">Все списки</option>
                                @foreach($worksheets as $worksheet)
                                    <option
                                        value="{{ $worksheet->id }}" {{ request('worksheet_id') == $worksheet->id ? 'selected' : '' }}>
                                        {{ Str::limit($worksheet->title, 30) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="user_id" class="form-label">Пользователь</label>
                            <select class="form-control" id="user_id" name="user_id">
                                <option value="">Все пользователи</option>
                                @foreach($users as $user)
                                    <option
                                        value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Статус</label>
                            <select class="form-control" id="status" name="status">
                                <option value="">Все статусы</option>
                                <option value="bought" {{ request('status') === 'bought' ? 'selected' : '' }}>Куплен
                                </option>
                                <option value="not_bought" {{ request('status') === 'not_bought' ? 'selected' : '' }}>Не
                                    куплен
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="has_price" class="form-label">Наличие цены</label>
                            <select class="form-control" id="has_price" name="has_price">
                                <option value="">Все</option>
                                <option value="yes" {{ request('has_price') === 'yes' ? 'selected' : '' }}>С ценой
                                </option>
                                <option value="no" {{ request('has_price') === 'no' ? 'selected' : '' }}>Без цены
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-2">
                            <label for="min_price" class="form-label">Мин. цена</label>
                            <input type="number" step="0.01" class="form-control" id="min_price" name="min_price"
                                   value="{{ request('min_price') }}" placeholder="0.00">
                        </div>
                        <div class="col-md-2">
                            <label for="max_price" class="form-label">Макс. цена</label>
                            <input type="number" step="0.01" class="form-control" id="max_price" name="max_price"
                                   value="{{ request('max_price') }}" placeholder="9999.99">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search"></i> Применить
                            </button>
                            @if(request('search') || request('worksheet_id') || request('user_id') || request('status') || request('has_price') || request('min_price') || request('max_price'))
                                <a href="{{ route('backend.worksheet-items.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Сбросить
                                </a>
                            @endif
                        </div>
                    </div>
                    {{-- Сохраняем параметры сортировки --}}
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                    @if(request('direction'))
                        <input type="hidden" name="direction" value="{{ request('direction') }}">
                    @endif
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
                        <th><i class="fas fa-list mr-1"></i> Список покупок</th>
                        <th><i class="fas fa-user mr-1"></i> Пользователь</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'quantity', 'direction' => request('direction') === 'asc' && request('sort') === 'quantity' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-calculator mr-1"></i> Количество
                                @if(request('sort') === 'quantity')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'direction' => request('direction') === 'asc' && request('sort') === 'price' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-ruble-sign mr-1"></i> Цена
                                @if(request('sort') === 'price')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-coins mr-1"></i> Сумма</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'is_buy', 'direction' => request('direction') === 'asc' && request('sort') === 'is_buy' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-info-circle mr-1"></i> Статус
                                @if(request('sort') === 'is_buy')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => request('direction') === 'asc' && request('sort') === 'created_at' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-calendar mr-1"></i> Создан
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
                    @forelse($worksheetItems as $item)
                        <tr class="{{ $item->is_buy ? 'table-success' : 'table-light' }}">
                            <td>{{ $item->id }}</td>
                            <td>
                                <a href="{{ route('backend.worksheet-items.show', $item) }}"
                                   class="text-decoration-none">
                                    {{ $item->name }}
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('backend.worksheets.show', $item->worksheet) }}"
                                   class="text-decoration-none">
                                    {{ $item->worksheet->title }}
                                </a>
                            </td>
                            <td>
                                <span
                                    class="badge bg-info">{{ $item->user->name ?? 'Пользователь #' . $item->user_id }}</span>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>
                                @if($item->price)
                                    {{ number_format($item->price, 2) }} ₽
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($item->price)
                                    <strong>{{ number_format($item->getTotalPrice(), 2) }} ₽</strong>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($item->is_buy)
                                    <span class="badge bg-success">Куплен</span>
                                @else
                                    <span class="badge bg-warning">Не куплен</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $item->created_at->format('d.m.Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('backend.worksheet-items.show', $item) }}"
                                       class="btn btn-outline-info btn-sm"
                                       title="Просмотр">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('backend.worksheet-items.edit', $item) }}"
                                       class="btn btn-outline-warning btn-sm"
                                       title="Редактировать">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('backend.worksheet-items.destroy', $item) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Вы уверены, что хотите удалить этот товар?')"
                                                title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <br>
                                Товары не найдены
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($worksheetItems->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $worksheetItems->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
