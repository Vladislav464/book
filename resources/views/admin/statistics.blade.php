@extends('admin.layout')

@section('title', 'Статистика')
@section('page-title', 'Статистика')

@section('content')
<div class="statistics-admin">
    <!-- Общая статистика -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon recipes">
                <i class="fas fa-utensils"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ \App\Models\Recipe::count() }}</div>
                <div class="stat-label">Всего рецептов</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon users">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ \App\Models\User::count() }}</div>
                <div class="stat-label">Пользователей</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon comments">
                <i class="fas fa-comments"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ \App\Models\Comment::count() }}</div>
                <div class="stat-label">Комментариев</div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon views">
                <i class="fas fa-eye"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ \App\Models\Recipe::sum('views') }}</div>
                <div class="stat-label">Просмотров</div>
            </div>
        </div>
    </div>

    <!-- Популярные категории -->
    <div class="section">
        <div class="section-header">
            <h2><i class="fas fa-chart-pie"></i> Популярные категории</h2>
        </div>
        
        <div class="chart-container">
            <div class="chart-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Категория</th>
                            <th>Количество рецептов</th>
                            <th>Процент</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalRecipes = \App\Models\Recipe::count();
                        @endphp
                        @foreach($popularCategories as $category)
                        @php
                            $percentage = $totalRecipes > 0 ? round(($category->recipes_count / $totalRecipes) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>
                                <div class="category-with-color">
                                    <div class="color-dot" style="background: {{ $category->color }}"></div>
                                    {{ $category->name }}
                                </div>
                            </td>
                            <td>{{ $category->recipes_count }}</td>
                            <td>
                                <div class="percentage-bar">
                                    <div class="bar-bg">
                                        <div class="bar-fill" style="width: {{ $percentage }}%; background: {{ $category->color }}"></div>
                                    </div>
                                    <span class="percentage-text">{{ $percentage }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Активные пользователи -->
    <div class="section">
        <div class="section-header">
            <h2><i class="fas fa-user-chart"></i> Самые активные пользователи</h2>
        </div>
        
        <div class="chart-container">
            <div class="chart-card">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Пользователь</th>
                            <th>Количество рецептов</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeUsers as $user)
                        <tr>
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
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->recipes_count }}</td>
                            <td>
                                @if($user->is_admin)
                                    <span class="status-badge status-published">Админ</span>
                                @else
                                    <span class="status-badge status-unpublished">Пользователь</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.stat-icon.comments { background: #9b59b6; }
.stat-icon.views { background: #f39c12; }

.chart-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    padding: 1.5rem;
}

.chart-card {
    overflow-x: auto;
}

.category-with-color {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.color-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.percentage-bar {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.bar-bg {
    flex: 1;
    height: 8px;
    background: #f0f0f0;
    border-radius: 4px;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 1s ease;
}

.percentage-text {
    min-width: 50px;
    text-align: right;
    font-weight: 600;
    color: #2c3e50;
}

.user-email {
    font-size: 0.85rem;
    color: #666;
    margin-top: 0.1rem;
}
</style>
@endsection