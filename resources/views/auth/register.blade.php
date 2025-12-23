@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <div class="auth-container" style="max-width: 400px; margin: 4rem auto; background: white; padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow);">
        <h2 class="section-title" style="text-align: center; margin-bottom: 2rem;">Регистрация</h2>
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">Имя</label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name') }}" 
                       required 
                       autocomplete="name" 
                       autofocus>
                @error('name')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email адрес</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email">
                @error('email')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       required 
                       autocomplete="new-password">
                <small style="display: block; margin-top: 0.3rem; color: #666;">
                    Минимум 8 символов
                </small>
                @error('password')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password-confirm" class="form-label">Подтвердите пароль</label>
                <input type="password" 
                       id="password-confirm" 
                       name="password_confirmation" 
                       class="form-control" 
                       required 
                       autocomplete="new-password">
            </div>
            
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <div class="form-check">
                    <input type="checkbox" 
                           id="terms" 
                           name="terms" 
                           class="form-check-input" 
                           required>
                    <label for="terms" class="form-check-label">
                        Я соглашаюсь с 
                        <a href="#" style="color: var(--primary-color);">условиями использования</a>
                    </label>
                    @error('terms')
                        <div class="alert alert-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                Зарегистрироваться
            </button>
            
            <div class="auth-divider" style="text-align: center; margin: 1.5rem 0; position: relative;">
                <span style="background: white; padding: 0 1rem; color: #666;">или</span>
                <hr style="position: absolute; top: 50%; left: 0; right: 0; z-index: -1;">
            </div>
            
            <div class="auth-links" style="text-align: center;">
                <p style="margin-bottom: 1rem;">Уже есть аккаунт?</p>
                <a href="{{ route('login') }}" class="btn btn-outline" style="width: 100%;">
                    Войти
                </a>
            </div>
        </form>
    </div>
@endsection