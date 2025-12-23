@extends('layouts.app')

@section('title', 'Поиск рецептов')

@section('content')
    <div class="search-section">
        <h1 class="section-title">Поиск рецептов</h1>
        
        <!-- Форма поиска и фильтров -->
        <div class="search-filters">
            <form method="GET" action="{{ route('search') }}" class="search-form">
                <div class="search-bar">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Поиск по названию, ингредиентам..."
                           class="form-control search-input">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Найти
                    </button>
                </div>
                
                <div class="filters-grid">
                    <div class="form-group">
                        <label for="category" class="form-label">Категория</label>
                        <select id="category" name="category" class="form-control">
                            <option value="">Все категории</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="difficulty" class="form-label">Сложность</label>
                        <select id="difficulty" name="difficulty" class="form-control">
                            <option value="">Любая</option>
                            <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Легкая</option>
                            <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }}>Средняя</option>
                            <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }}>Сложная</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="max_time" class="form-label">Макс. время (мин)</label>
                        <input type="number" 
                               id="max_time" 
                               name="max_time" 
                               value="{{ request('max_time') }}" 
                               class="form-control"
                               min="1"
                               placeholder="60">
                    </div>
                    
                    <div class="form-group">
                        <label for="min_rating" class="form-label">Мин. рейтинг</label>
                        <select id="min_rating" name="min_rating" class="form-control">
                            <option value="">Любой</option>
                            <option value="4" {{ request('min_rating') == '4' ? 'selected' : '' }}>4+ ★</option>
                            <option value="3" {{ request('min_rating') == '3' ? 'selected' : '' }}>3+ ★</option>
                            <option value="2" {{ request('min_rating') == '2' ? 'selected' : '' }}>2+ ★</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="sort" class="form-label">Сортировка</label>
                        <select id="sort" name="sort" class="form-control">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Сначала новые</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Популярные</option>
                            <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>По рейтингу</option>
                            <option value="time" {{ request('sort') == 'time' ? 'selected' : '' }}>По времени</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Применить фильтры</button>
                        <a href="{{ route('search') }}" class="btn btn-outline">Сбросить</a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Результаты поиска -->
        @if(request()->hasAny(['search', 'category', 'difficulty', 'max_time', 'min_rating']))
            <div class="search-results">
                <h2 class="mb-2">Найдено рецептов: {{ $recipes->total() }}</h2>
                
                @if($recipes->isEmpty())
                    <div class="alert alert-warning">
                        По вашему запросу ничего не найдено. Попробуйте изменить параметры поиска.
                    </div>
                @else
                    <div class="recipes-grid">
                        @foreach($recipes as $recipe)
                            @include('recipes.partials.card', ['recipe' => $recipe])
                        @endforeach
                    </div>
                    
                    {{ $recipes->withQueryString()->links() }}
                @endif
            </div>
        @endif
    </div>
@endsection

@section('styles')
<style>
    .search-filters {
        background: white;
        padding: 2rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 2rem;
    }
    
    .search-bar {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .search-input {
        flex: 1;
        padding: 1rem;
        font-size: 1.1rem;
    }
    
    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }
</style>
@endsection