@extends('layouts.admin')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">
            <i class="fas fa-list mr-2"></i>
            Списки покупок
        </h1>
        <div class="d-flex">
            <a href="{{ route('backend.worksheets.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Создать список
            </a>
        </div>
    </div>
@endsection

@section('admin_content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Список покупок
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
                <form method="GET" action="{{ route('backend.worksheets.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Поиск</label>
                        <input type="text" class="form-control" id="search" name="search"
                               value="{{ request('search') }}" placeholder="Название">
                    </div>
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
                        <label for="status" class="form-label">Статус</label>
                        <select class="form-control" id="status" name="status">
                            <option value="">Все статусы</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Активный
                            </option>
                            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>
                                Завершен
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Применить
                        </button>
                        @if(request('search') || request('user_id') || request('status'))
                            <a href="{{ route('backend.worksheets.index') }}" class="btn btn-secondary">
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
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'title', 'direction' => request('direction') === 'asc' && request('sort') === 'title' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-heading mr-1"></i> Название
                                @if(request('sort') === 'title')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-user mr-1"></i> Пользователь</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => request('direction') === 'asc' && request('sort') === 'status' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-info-circle mr-1"></i> Статус
                                @if(request('sort') === 'status')
                                    <i class="fas fa-sort-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @else
                                    <i class="fas fa-sort text-muted"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="fas fa-box mr-1"></i> Товаров</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'total_sum', 'direction' => request('direction') === 'asc' && request('sort') === 'total_sum' ? 'desc' : 'asc']) }}"
                               class="text-decoration-none text-dark">
                                <i class="fas fa-ruble-sign mr-1"></i> Общая сумма
                                @if(request('sort') === 'total_sum')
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
                    @forelse($worksheets as $worksheet)
                        <tr>
                            <td>{{ $worksheet->id }}</td>
                            <td>
                                <a href="{{ route('backend.worksheets.show', $worksheet) }}"
                                   class="text-decoration-none">
                                    {{ $worksheet->title }}
                                </a>
                                @if($worksheet->is_manual_total)
                                    <small class="text-muted">(ручная сумма)</small>
                                @endif
                            </td>
                            <td>
                                <span
                                    class="badge bg-info">{{ $worksheet->user->name ?? 'Пользователь #' . $worksheet->user_id }}</span>
                            </td>
                            <td>
                                @if($worksheet->status === 'active')
                                    <span class="badge bg-success">Активный</span>
                                @else
                                    <span class="badge bg-secondary">Завершен</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $worksheet->items->count() }}</span>
                            </td>
                            <td>
                                @if($worksheet->total_sum)
                                    <strong>{{ number_format($worksheet->total_sum, 2) }} ₽</strong>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $worksheet->created_at->format('d.m.Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('backend.worksheets.show', $worksheet) }}"
                                       class="btn btn-outline-info btn-sm"
                                       title="Просмотр">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('backend.worksheets.edit', $worksheet) }}"
                                       class="btn btn-outline-warning btn-sm"
                                       title="Редактировать">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if($worksheet->status === 'active')
                                        <form action="{{ route('backend.worksheets.complete', $worksheet) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success btn-sm"
                                                    title="Завершить">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('backend.worksheets.activate', $worksheet) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-warning btn-sm"
                                                    title="Активировать">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('backend.worksheets.destroy', $worksheet) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Вы уверены, что хотите удалить этот список покупок?')"
                                                title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <br>
                                Списки покупок не найдены
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($worksheets->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $worksheets->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endsection
