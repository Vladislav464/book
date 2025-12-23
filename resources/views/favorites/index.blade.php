@extends('layouts.app')

@section('title', 'Избранные рецепты')

@section('content')
    <div class="favorites-section">
        <h1 class="section-title">Избранные рецепты</h1>
        
        @if($recipes->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-heart fa-3x"></i>
                </div>
                <h3>У вас пока нет избранных рецептов</h3>
                <p>Нажимайте на ❤️ чтобы добавлять рецепты в избранное</p>
                <a href="{{ route('recipes.index') }}" class="btn btn-primary">Найти рецепты</a>
            </div>
        @else
            <div class="recipes-grid">
                @foreach($recipes as $recipe)
                    @include('recipes.partials.card', ['recipe' => $recipe])
                @endforeach
            </div>
            
            {{ $recipes->links() }}
        @endif
    </div>
@endsection

@section('styles')
<style>
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
    }
    
    .empty-icon {
        color: var(--primary-color);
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