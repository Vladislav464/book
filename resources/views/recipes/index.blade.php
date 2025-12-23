@extends('layouts.app')

@section('title', 'Все рецепты')

@section('content')
    <div class="recipes-page">
        <h1 class="section-title">Все рецепты</h1>
        
        <div class="categories-filter">
            <h3>Категории</h3>
            <div class="categories">
                <a href="{{ route('recipes.index') }}" 
                   class="category-badge {{ !request('category') ? 'active' : '' }}">
                    Все категории
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('recipes.index', ['category' => $category->id]) }}" 
                       class="category-badge {{ request('category') == $category->id ? 'active' : '' }}"
                       style="background: {{ $category->color }}20; color: {{ $category->color }};">
                        {{ $category->name }} ({{ $category->recipes_count }})
                    </a>
                @endforeach
            </div>
        </div>
        
        @if($recipes->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-utensils fa-3x"></i>
                </div>
                <h3>Рецепты не найдены</h3>
                <p>Попробуйте изменить параметры поиска или добавьте свой первый рецепт!</p>
                @auth
                    <a href="{{ route('recipes.create') }}" class="btn btn-primary">Добавить рецепт</a>
                @endauth
            </div>
        @else
            <div class="recipes-grid">
                @foreach($recipes as $recipe)
                    <div class="recipe-card">
                        @if($recipe->image)
                            <img src="{{ asset('storage/' . $recipe->image) }}" 
                                 alt="{{ $recipe->title }}" 
                                 class="recipe-image">
                        @else
                            <div class="recipe-image-placeholder">
                                <i class="fas fa-utensils fa-3x"></i>
                            </div>
                        @endif
                        <div class="recipe-content">
                            <div class="recipe-category">
                                <span class="category-badge" style="background: {{ $recipe->category->color }}20; color: {{ $recipe->category->color }};">
                                    {{ $recipe->category->name }}
                                </span>
                            </div>
                            <h3 class="recipe-title">
                                <a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a>
                            </h3>
                            <p class="recipe-description">{{ Str::limit($recipe->description, 100) }}</p>
                            <div class="recipe-meta">
                                <span><i class="fas fa-clock"></i> {{ $recipe->cooking_time }} мин.</span>
                                <span><i class="fas fa-user-friends"></i> {{ $recipe->servings }} порц.</span>
                                <span class="difficulty difficulty-{{ $recipe->difficulty }}">
                                    @switch($recipe->difficulty)
                                        @case('easy') Легко @break
                                        @case('medium') Средне @break
                                        @case('hard') Сложно @break
                                    @endswitch
                                </span>
                            </div>
                            <div class="recipe-footer">
                                <div class="recipe-author">
                                    <i class="fas fa-user"></i> {{ $recipe->user->name }}
                                </div>
                                <div class="recipe-stats">
                                    <span><i class="fas fa-eye"></i> {{ $recipe->views }}</span>
                                    <span><i class="fas fa-heart"></i> {{ $recipe->likedBy() }}</span>
                                    <span><i class="fas fa-star"></i> {{ number_format($recipe->average_rating, 1) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="pagination">
                {{ $recipes->links() }}
            </div>
        @endif
    </div>
@endsection

@section('styles')
<style>
    .categories-filter {
        background: white;
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 2rem;
    }
    
    .categories {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1rem;
    }
    
    .category-badge.active {
        font-weight: bold;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    .recipe-image-placeholder {
        width: 100%;
        height: 200px;
        background: var(--gray-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ccc;
    }
    
    .recipe-category {
        margin-bottom: 0.5rem;
    }
    
    .recipe-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #eee;
    }
    
    .recipe-author {
        font-size: 0.9rem;
        color: #666;
    }
    
    .recipe-stats {
        display: flex;
        gap: 1rem;
        font-size: 0.9rem;
        color: #666;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin: 2rem 0;
    }
    
    .empty-icon {
        color: var(--accent-color);
        margin-bottom: 1.5rem;
    }
    
    .empty-state h3 {
        margin-bottom: 1rem;
        color: var(--secondary-color);
    }
    
    .empty-state p {
        color: #666;
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
</style>
@endsection