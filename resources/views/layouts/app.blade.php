<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Вкусная книга') - Рецепты для всей семьи</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @yield('styles')
</head>
<body>
    <!-- Шапка -->
    <header class="header">
        <nav class="nav container">
            <a href="{{ route('home') }}" class="logo">
                <i class="fas fa-book-open logo-icon"></i>
                Вкусная книга
            </a>
            
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Главная</a></li>
                <li><a href="{{ route('recipes.index') }}" class="{{ request()->routeIs('recipes.*') ? 'active' : '' }}">Рецепты</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">О нас</a></li>
                
                @auth
                    <li><a href="{{ route('recipes.create') }}">Добавить рецепт</a></li>
                    @if(auth()->user()->is_admin)
                        <li><a href="{{ route('admin.dashboard') }}">Админ-панель</a></li>
                    @endif
                @endauth
            </ul>
            
            <div class="user-menu">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">Войти</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Регистрация</a>
                @else
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="btn btn-outline">
                        Выйти
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                @endguest
            </div>
        </nav>
    </header>

    <!-- Основное содержимое -->
    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Подвал -->
    <footer class="footer">
        <div class="container footer-content">
            <div class="footer-about">
                <div class="footer-logo">Вкусная книга</div>
                <p>Сборник лучших рецептов для домашнего приготовления. Делитесь своими рецептами и находите новые!</p>
            </div>
            
            <div class="footer-links">
                <h4>Навигация</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Главная</a></li>
                    <li><a href="{{ route('recipes.index') }}">Все рецепты</a></li>
                    <li><a href="{{ route('about') }}">О проекте</a></li>
                    <li><a href="{{ route('recipes.create') }}">Добавить рецепт</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Категории</h4>
                <ul>
                    @foreach(App\Models\Category::limit(5)->get() as $category)
                        <li><a href="#">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Контакты</h4>
                <ul>
                    <li><i class="fas fa-envelope"></i> info@tastybook.ru</li>
                    <li><i class="fas fa-phone"></i> +7 (999) 123-45-67</li>
                    <li><i class="fas fa-map-marker-alt"></i> Москва, ул. Кулинарная, 15</li>
                </ul>
            </div>
        </div>
        
        <div class="copyright container">
            <p>&copy; {{ date('Y') }} Вкусная книга. Все права защищены.</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>