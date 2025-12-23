@extends('admin.layout')

@section('title', 'Управление пользователями')
@section('page-title', 'Управление пользователями')

@section('content')
<div class="users-admin">
    <!-- Поиск -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.users') }}" class="filters-form">
            <div class="filter-row">
                <div class="filter-group">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Поиск по имени или email..."
                           class="form-control">
                </div>
                
                <div class="filter-group">
                    <select name="role" class="form-control">
                        <option value="">Все роли</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Администраторы</option>
                        <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Пользователи</option>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Поиск
                    </button>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline">
                        Сбросить
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Таблица пользователей -->
    <div class="table-container">
        @if($users->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <h3>Пользователи не найдены</h3>
                <p>Попробуйте изменить параметры поиска</p>
            </div>
        @else
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Email</th>
                        <th>Рецептов</th>
                        <th>Дата регистрации</th>
                        <th>Статус</th>
                        <th>Роль</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>
                            <div class="user-info-cell">
                                <div class="user-avatar-small">
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}">
                                    @else
                                        <i class="fas fa-user-circle"></i>
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->id == auth()->id())
                                        <span class="badge-you">Вы</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->recipes_count }}</td>
                        <td>{{ $user->created_at->format('d.m.Y') }}</td>
                        <td>
                            @if($user->email_verified_at)
                                <span class="status-badge status-published">Подтвержден</span>
                            @else
                                <span class="status-badge status-pending">Не подтвержден</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_admin)
                                <span class="status-badge status-published">Администратор</span>
                            @else
                                <span class="status-badge status-unpublished">Пользователь</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                @if($user->id != auth()->id())
                                    <form action="{{ route('admin.users.toggle-admin', $user) }}" 
                                          method="POST"
                                          onsubmit="return confirm('{{ $user->is_admin ? 'Снять права администратора?' : 'Назначить администратором?' }}')">
                                        @csrf
                                        <button type="submit" 
                                                class="btn-icon {{ $user->is_admin ? 'unpublish' : 'publish' }}" 
                                                title="{{ $user->is_admin ? 'Снять админа' : 'Назначить админом' }}">
                                            <i class="fas fa-user-shield"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn-icon" disabled title="Это вы">
                                        <i class="fas fa-user"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Пагинация -->
            <div class="pagination">
                {{ $users->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
.user-info-cell {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar-small {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: #999;
    overflow: hidden;
}

.user-avatar-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.badge-you {
    display: inline-block;
    background: #3498db;
    color: white;
    font-size: 0.7rem;
    padding: 0.1rem 0.4rem;
    border-radius: 3px;
    margin-left: 0.5rem;
}

.btn-icon:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>
@endsection