@extends('admin.layout')

@section('title', 'Дашборд')
@section('page-title', 'Дашборд')

@section('content')
<div class="dashboard">
    <!-- Статистика -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon recipes">
                <i class="fas fa-utensils"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total_recipes'] }}</div>
                <div class="stat-label">Всего рецептов</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon users">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Пользователей</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon categories">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total_categories'] }}</div>
                <div class="stat-label">Категорий</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['pending_recipes'] }}</div>
                <div class="stat-label">Ожидают публикации</div>
            </div>
        </div>
    </div>

    <!-- Последние рецепты -->
    <div class="section">
        <div class="section-header">
            <h2><i class="fas fa-history"></i> Последние рецепты</h2>
            <a href="{{ route('admin.recipes') }}" class="btn btn-outline">Все рецепты</a>
        </div>
        
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Автор</th>
                        <th>Категория</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRecipes as $recipe)
                    <tr>
                        <td>
                            <strong>{{ $recipe->title }}</strong>
                        </td>
                        <td>{{ $recipe->user->name }}</td>
                        <td>
                            <span class="category-badge" style="background: {{ $recipe->category->color }}20; color: {{ $recipe->category->color }}; padding: 0.2rem 0.5rem; border-radius: 3px;">
                                {{ $recipe->category->name }}
                            </span>
                        </td>
                        <td>{{ $recipe->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            @if($recipe->is_published)
                                <span class="status-badge status-published">Опубликован</span>
                            @else
                                <span class="status-badge status-pending">На модерации</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('recipes.show', $recipe) }}" class="btn-icon view" title="Просмотреть">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$recipe->is_published)
                                    <form action="{{ route('admin.recipes.publish', $recipe) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-icon publish" title="Опубликовать">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.recipes.unpublish', $recipe) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-icon unpublish" title="Снять с публикации">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Нет рецептов</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Последние пользователи -->
    <div class="section">
        <div class="section-header">
            <h2><i class="fas fa-user-plus"></i> Последние пользователи</h2>
            <a href="{{ route('admin.users') }}" class="btn btn-outline">Все пользователи</a>
        </div>
        
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Рецептов</th>
                        <th>Дата регистрации</th>
                        <th>Роль</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->recipes_count }}</td>
                        <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            @if($user->is_admin)
                                <span class="status-badge status-published">Админ</span>
                            @else
                                <span class="status-badge status-unpublished">Пользователь</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                @if($user->id != auth()->id())
                                    <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-icon {{ $user->is_admin ? 'unpublish' : 'publish' }}" 
                                                title="{{ $user->is_admin ? 'Снять админа' : 'Назначить админом' }}">
                                            <i class="fas fa-user-shield"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Нет пользователей</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.section {
    margin-bottom: 3rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.section-header h2 {
    margin: 0;
    font-size: 1.3rem;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.text-center {
    text-align: center;
    padding: 2rem;
    color: #7f8c8d;
}
</style>
@endsection