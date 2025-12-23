<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Админ-панель') - Вкусная книга</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @yield('styles')
</head>
<body>
    <div class="admin-layout">
        <!-- Сайдбар -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <div class="admin-logo">
                    <i class="fas fa-cog"></i>
                    <h2>Вкусная книга</h2>
                    <small>Админ-панель</small>
                </div>
            </div>

            <div class="admin-user">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="user-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Администратор</span>
                </div>
            </div>

            <nav class="admin-nav">
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Дашборд</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.recipes') }}" class="{{ request()->routeIs('admin.recipes*') ? 'active' : '' }}">
                            <i class="fas fa-utensils"></i>
                            <span>Рецепты</span>
                            <span class="badge">{{ \App\Models\Recipe::where('is_published', false)->count() }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                            <i class="fas fa-tags"></i>
                            <span>Категории</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Пользователи</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.statistics') }}" class="{{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                            <i class="fas fa-chart-bar"></i>
                            <span>Статистика</span>
                        </a>
                    </li>
                </ul>

                <div class="nav-divider"></div>

                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('home') }}">
                            <i class="fas fa-home"></i>
                            <span>На сайт</span>
                        </a>
                    </li>
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Выйти</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Основной контент -->
        <main class="admin-main">
            <!-- Шапка -->
            <header class="admin-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>@yield('page-title', 'Админ-панель')</h1>
                </div>
                <div class="header-right">
                    <div class="header-actions">
                        <a href="{{ route('recipes.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Добавить рецепт
                        </a>
                    </div>
                </div>
            </header>

            <!-- Контент -->
            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
    <script>
        // Переключение сайдбара
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.admin-layout').classList.toggle('sidebar-collapsed');
        });
    </script>
</body>
</html>