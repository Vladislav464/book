<!DOCTYPE html>
<html>
<head>
    <title>Ультра-простой тест</title>
</head>
<body>
    <h1>Тестовая страница работает!</h1>
    
    <h2>Информация:</h2>
    <ul>
        <li>Текущий URL: <script>document.write(window.location.href);</script></li>
        <li>Путь: <script>document.write(window.location.pathname);</script></li>
        <li>Вы авторизованы: {{ auth()->check() ? 'ДА' : 'НЕТ' }}</li>
        @if(auth()->check())
        <li>Ваше имя: {{ auth()->user()->name }}</li>
        @endif
    </ul>
    
    <h2>Ссылки для тестирования:</h2>
    <ul>
        <li><a href="/">Главная</a></li>
        <li><a href="/recipes">Все рецепты</a></li>
        <li><a href="/recipes/create">Создать рецепт (основная)</a></li>
        <li><a href="/test-simple-page">Эта же страница</a></li>
        <li><a href="/login">Войти</a></li>
        <li><a href="/register">Регистрация</a></li>
    </ul>
    
    <h2>Проверка маршрутов:</h2>
    <form method="GET" action="/recipes/create" style="border: 1px solid #ccc; padding: 20px;">
        <h3>Прямой переход на /recipes/create</h3>
        <p>Нажмите кнопку ниже или перейдите по ссылке выше</p>
        <button type="submit">Перейти на /recipes/create</button>
    </form>
</body>
</html>