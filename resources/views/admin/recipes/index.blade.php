@extends('admin.layout')

@section('title', 'Управление рецептами')
@section('page-title', 'Управление рецептами')

@section('content')
<div class="recipes-admin">
    <!-- Фильтры -->
    <div class="filters-card">
        <form method="GET" action="{{ route('admin.recipes') }}" class="filters-form">
            <div class="filter-row">
                <div class="filter-group">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Поиск по названию или описанию..."
                           class="form-control">
                </div>
                
                <div class="filter-group">
                    <select name="status" class="form-control">
                        <option value="">Все статусы</option>
                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Опубликованные</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>На модерации</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <select name="category" class="form-control">
                        <option value="">Все категории</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Поиск
                    </button>
                    <a href="{{ route('admin.recipes') }}" class="btn btn-outline">
                        Сбросить
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Таблица рецептов -->
    <div class="table-container">
        @if($recipes->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-utensils fa-3x"></i>
                </div>
                <h3>Рецепты не найдены</h3>
                <p>Попробуйте изменить параметры поиска</p>
            </div>
        @else
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Автор</th>
                        <th>Категория</th>
                        <th>Просмотры</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recipes as $recipe)
                    <tr>
                        <td>{{ $recipe->id }}</td>
                        <td>
                            <strong>{{ $recipe->title }}</strong>
                            <div class="recipe-excerpt">{{ Str::limit($recipe->description, 50) }}</div>
                        </td>
                        <td>{{ $recipe->user->name }}</td>
                        <td>
                            <span class="category-badge" style="background: {{ $recipe->category->color }}20; color: {{ $recipe->category->color }}; padding: 0.2rem 0.5rem; border-radius: 3px;">
                                {{ $recipe->category->name }}
                            </span>
                        </td>
                        <td>{{ $recipe->views }}</td>
                        <td>{{ $recipe->created_at->format('d.m.Y') }}</td>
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
                                        <button type="submit" class="btn-icon publish" title="Опубликовать" onclick="return confirm('Опубликовать рецепт?')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.recipes.unpublish', $recipe) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-icon unpublish" title="Снять с публикации" onclick="return confirm('Снять рецепт с публикации?')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.recipes.delete', $recipe) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon delete" title="Удалить" onclick="return confirm('Удалить рецепт? Это действие нельзя отменить.')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Пагинация -->
            <div class="pagination">
                {{ $recipes->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
.filters-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.filter-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

@media (max-width: 768px) {
    .filter-row {
        grid-template-columns: 1fr;
    }
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-actions {
    display: flex;
    gap: 0.5rem;
}

.recipe-excerpt {
    font-size: 0.85rem;
    color: #666;
    margin-top: 0.3rem;
    line-height: 1.3;
}
</style>
@endsection