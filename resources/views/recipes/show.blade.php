@extends('layouts.app')

@section('title', $recipe->title . ' - Вкусная книга')

@section('content')
<div class="recipe-detail-page">
    <!-- Хлебные крошки -->
    <nav class="breadcrumbs">
        <a href="{{ route('home') }}">Главная</a> /
        <a href="{{ route('recipes.index') }}">Рецепты</a> /
        <span>{{ $recipe->title }}</span>
    </nav>

    <!-- Заголовок рецепта -->
    <div class="recipe-header">
        <div class="recipe-title-section">
            <h1>{{ $recipe->title }}</h1>
            <div class="recipe-meta">
                <span class="recipe-author">
                    <i class="fas fa-user"></i> {{ $recipe->user->name }}
                </span>
                <span class="recipe-date">
                    <i class="fas fa-calendar"></i> {{ $recipe->created_at->format('d.m.Y') }}
                </span>
                @if(!$recipe->is_published)
                    <span class="recipe-status unpublished">
                        <i class="fas fa-clock"></i> На модерации
                    </span>
                @endif
            </div>
        </div>
        
        <!-- Кнопки действий (только для автора или админа) -->
        @if(auth()->check() && (auth()->id() == $recipe->user_id || auth()->user()->is_admin))
        <div class="recipe-actions">
            <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-outline">
                <i class="fas fa-edit"></i> Редактировать
            </a>
        </div>
        @endif
    </div>

    <!-- Изображение рецепта -->
    <div class="recipe-image-section">
        @if($recipe->image)
            <img src="{{ asset('storage/' . $recipe->image) }}" 
                 alt="{{ $recipe->title }}"
                 class="recipe-main-image">
        @else
            <div class="recipe-image-placeholder">
                <i class="fas fa-utensils fa-5x"></i>
                <p>Нет изображения</p>
            </div>
        @endif
    </div>

    <!-- Статистика рецепта -->
    <div class="recipe-stats">
        <div class="stat-item">
            <div class="stat-value">{{ $recipe->cooking_time }}</div>
            <div class="stat-label">минут</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value">{{ $recipe->servings }}</div>
            <div class="stat-label">порций</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value">{{ number_format($recipe->average_rating, 1) }}</div>
            <div class="stat-label">рейтинг</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value">{{ $recipe->views }}</div>
            <div class="stat-label">просмотров</div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value">{{ $recipe->comments->count() }}</div>
            <div class="stat-label">комментариев</div>
        </div>
    </div>

    <!-- Категория и сложность -->
    <div class="recipe-tags">
        <span class="category-tag" style="background: {{ $recipe->category->color }}20; color: {{ $recipe->category->color }};">
            <i class="fas fa-tag"></i> {{ $recipe->category->name }}
        </span>
        
        <span class="difficulty-tag difficulty-{{ $recipe->difficulty }}">
            <i class="fas fa-signal"></i>
            @switch($recipe->difficulty)
                @case('easy') Легко @break
                @case('medium') Средне @break
                @case('hard') Сложно @break
            @endswitch
        </span>
    </div>

    <!-- Описание рецепта -->
    <div class="recipe-description">
        <h2><i class="fas fa-align-left"></i> Описание</h2>
        <p>{{ $recipe->description }}</p>
    </div>

    <!-- Ингредиенты и инструкции -->
    <div class="recipe-content-grid">
        <div class="ingredients-section">
            <h2><i class="fas fa-shopping-basket"></i> Ингредиенты</h2>
            <div class="ingredients-list">
                @foreach(explode("\n", $recipe->ingredients) as $ingredient)
                    @if(trim($ingredient))
                        <div class="ingredient-item">
                            <i class="fas fa-circle"></i>
                            <span>{{ trim($ingredient) }}</span>
                        </div>
                    @endif
                @endforeach
            </div>
            
            <button class="btn btn-primary shopping-list-btn">
                <i class="fas fa-list"></i> Добавить в избранное
            </button>
        </div>
        
        <div class="instructions-section">
            <h2><i class="fas fa-list-ol"></i> Способ приготовления</h2>
            <div class="instructions-list">
                @foreach(explode("\n", $recipe->instructions) as $index => $instruction)
                    @if(trim($instruction))
                        <div class="instruction-step">
                            <div class="step-number">{{ $index + 1 }}</div>
                            <div class="step-content">{{ trim($instruction) }}</div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Комментарии -->
    <div class="comments-section">
        <h2><i class="fas fa-comments"></i> Комментарии ({{ $recipe->comments->count() }})</h2>
        
        <!-- Форма комментария -->
        @auth
            <div class="comment-form">
                <form method="POST" action="{{ route('recipes.comments.store', $recipe) }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="content" class="form-label">Ваш комментарий</label>
                        <textarea id="content" 
                                  name="content" 
                                  class="form-control" 
                                  rows="3" 
                                  required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Оценка</label>
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <label>
                                    <input type="radio" 
                                           name="rating" 
                                           value="{{ $i }}" 
                                           required>
                                    <i class="fas fa-star"></i>
                                </label>
                            @endfor
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Добавить комментарий</button>
                </form>
            </div>
        @else
            <div class="login-prompt">
                <p>Войдите, чтобы оставить комментарий</p>
                <a href="{{ route('login') }}" class="btn btn-primary">Войти</a>
            </div>
        @endauth
        
        <!-- Список комментариев -->
        <div class="comments-list">
            @foreach($recipe->comments->sortByDesc('created_at') as $comment)
                <div class="comment">
                    <div class="comment-header">
                        <div class="comment-author">
                            <strong>{{ $comment->user->name }}</strong>
                            <div class="comment-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $comment->rating ? 'active' : '' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <div class="comment-date">
                            {{ $comment->created_at->format('d.m.Y H:i') }}
                        </div>
                    </div>
                    <div class="comment-content">
                        {{ $comment->content }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.recipe-detail-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.breadcrumbs {
    margin-bottom: 20px;
    color: #666;
}

.breadcrumbs a {
    color: #3498db;
    text-decoration: none;
}

.breadcrumbs a:hover {
    text-decoration: underline;
}

.recipe-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 30px;
}

.recipe-title-section h1 {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 10px;
}

.recipe-meta {
    display: flex;
    gap: 20px;
    color: #7f8c8d;
    font-size: 0.9rem;
}

.recipe-status.unpublished {
    color: #e74c3c;
    font-weight: bold;
}

.recipe-actions {
    display: flex;
    gap: 10px;
}

.recipe-image-section {
    margin-bottom: 30px;
}

.recipe-main-image {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.recipe-image-placeholder {
    width: 100%;
    height: 300px;
    background: #f8f9fa;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #bdc3c7;
}

.recipe-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin: 30px 0;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-size: 2rem;
    font-weight: bold;
    color: #e74c3c;
    margin-bottom: 5px;
}

.stat-label {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.recipe-tags {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.category-tag, .difficulty-tag {
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.difficulty-easy {
    background: #d4edda;
    color: #155724;
}

.difficulty-medium {
    background: #fff3cd;
    color: #856404;
}

.difficulty-hard {
    background: #f8d7da;
    color: #721c24;
}

.recipe-description {
    margin-bottom: 40px;
    padding: 25px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.recipe-description h2 {
    color: #2c3e50;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.recipe-description p {
    line-height: 1.7;
    color: #555;
    font-size: 1.1rem;
}

.recipe-content-grid {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 40px;
    margin-bottom: 40px;
}

@media (max-width: 768px) {
    .recipe-content-grid {
        grid-template-columns: 1fr;
    }
}

.ingredients-section, .instructions-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.ingredients-section h2, .instructions-section h2 {
    color: #2c3e50;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ingredients-list {
    margin-bottom: 20px;
}

.ingredient-item {
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ingredient-item:last-child {
    border-bottom: none;
}

.ingredient-item i {
    color: #27ae60;
    font-size: 0.6rem;
}

.shopping-list-btn {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
}

.instructions-list {
    counter-reset: step-counter;
}

.instruction-step {
    padding: 20px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    gap: 20px;
    counter-increment: step-counter;
}

.instruction-step:last-child {
    border-bottom: none;
}

.step-number {
    width: 40px;
    height: 40px;
    background: #e74c3c;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    flex-shrink: 0;
}

.step-content {
    flex: 1;
    line-height: 1.6;
    color: #555;
    padding-top: 5px;
}

.comments-section {
    margin-top: 50px;
}

.comments-section h2 {
    color: #2c3e50;
    margin-bottom: 30px;
}

.comment-form {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}

.login-prompt {
    text-align: center;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 30px;
}

.comments-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.comment {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.comment-author strong {
    display: block;
    margin-bottom: 5px;
    color: #2c3e50;
}

.comment-rating .fa-star {
    color: #ddd;
    font-size: 0.9rem;
}

.comment-rating .fa-star.active {
    color: #f39c12;
}

.comment-date {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.comment-content {
    line-height: 1.6;
    color: #555;
}

.btn {
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    transition: all 0.3s;
}

.btn-primary {
    background: #e74c3c;
    color: white;
}

.btn-primary:hover {
    background: #c0392b;
}

.btn-outline {
    background: white;
    color: #3498db;
    border: 2px solid #3498db;
}

.btn-outline:hover {
    background: #3498db;
    color: white;
}
</style>
@endsection