@extends('layouts.app')

@section('title', 'Главная - Вкусная книга')

@section('content')
    <!-- Герой-секция -->
    <section class="hero">
        <h1>Добро пожаловать в мир вкусных рецептов!</h1>
        <p>Откройте для себя тысячи проверенных рецептов, делитесь своими кулинарными шедеврами и вдохновляйтесь новыми идеями для приготовления.</p>
        <a href="{{ route('recipes.index') }}" class="btn btn-accent btn-large">Смотреть рецепты</a>
        <a href="{{ route('recipes.create') }}" class="btn btn-outline btn-large">Добавить свой рецепт</a>
    </section>

    <!-- Популярные категории -->
    <section class="categories-section">
        <h2 class="section-title">Популярные категории</h2>
        <div class="categories">
            @foreach($categories as $category)
                <a href="{{ route('recipes.index') }}?category={{ $category->id }}" 
                   class="category-badge" 
                   style="background: {{ $category->color }}20; color: {{ $category->color }};">
                    {{ $category->name }} ({{ $category->recipes_count }})
                </a>
            @endforeach
        </div>
    </section>

    <!-- Избранные рецепты -->
    <section class="featured-recipes">
        <h2 class="section-title">Избранные рецепты</h2>
        <div class="recipes-grid">
            @foreach($featured as $recipe)
                <div class="recipe-card">
                    <img src="{{ $recipe->image ? asset('storage/' . $recipe->image) : asset('images/default-recipe.jpg') }}" 
                         alt="{{ $recipe->title }}" 
                         class="recipe-image">
                    <div class="recipe-content">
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
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Популярные рецепты -->
    <section class="popular-recipes">
        <h2 class="section-title">Самые популярные рецепты</h2>
        <div class="recipes-grid">
            @foreach($popular as $recipe)
                <div class="recipe-card">
                    <img src="{{ $recipe->image ? asset('storage/' . $recipe->image) : asset('images/default-recipe.jpg') }}" 
                         alt="{{ $recipe->title }}" 
                         class="recipe-image">
                    <div class="recipe-content">
                        <h3 class="recipe-title">
                            <a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a>
                        </h3>
                        <div class="recipe-meta">
                            <span><i class="fas fa-eye"></i> {{ $recipe->views }} просмотров</span>
                            <span><i class="fas fa-star"></i> {{ number_format($recipe->average_rating, 1) }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Призыв к действию -->
    <section class="cta-section">
        <div class="cta-box" style="background: linear-gradient(135deg, #f39c12, #e74c3c); color: white; padding: 4rem; text-align: center; border-radius: var(--border-radius);">
            <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Станьте частью нашего сообщества!</h2>
            <p style="font-size: 1.2rem; margin-bottom: 2rem; max-width: 700px; margin-left: auto; margin-right: auto;">
                Присоединяйтесь к тысячам кулинаров, делитесь своими рецептами и находите вдохновение для новых кулинарных подвигов.
            </p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2rem;">Присоединиться бесплатно</a>
            @else
                <a href="{{ route('recipes.create') }}" class="btn btn-primary" style="font-size: 1.2rem; padding: 1rem 2rem;">Добавить рецепт</a>
            @endguest
        </div>
    </section>
@endsection