@extends('layouts.app')

@section('title', 'Вход в систему')

@section('content')
    <div class="auth-container" style="max-width: 400px; margin: 4rem auto; background: white; padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--box-shadow);">
        <h2 class="section-title" style="text-align: center; margin-bottom: 2rem;">Вход в систему</h2>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email адрес</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email" 
                       autofocus>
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
                       autocomplete="current-password">
                @error('password')
                    <div class="alert alert-error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem;">
                <div class="form-check">
                    <input type="checkbox" 
                           id="remember" 
                           name="remember" 
                           class="form-check-input" 
                           {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="form-check-label">Запомнить меня</label>
                </div>
                
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size: 0.9rem; color: var(--primary-color);">
                        Забыли пароль?
                    </a>
                @endif
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                Войти
            </button>
            
            <div class="auth-divider" style="text-align: center; margin: 1.5rem 0; position: relative;">
                <span style="background: white; padding: 0 1rem; color: #666;">или</span>
                <hr style="position: absolute; top: 50%; left: 0; right: 0; z-index: -1;">
            </div>
            
            <div class="auth-links" style="text-align: center;">
                <p style="margin-bottom: 1rem;">Нет аккаунта?</p>
                <a href="{{ route('register') }}" class="btn btn-outline" style="width: 100%;">
                    Зарегистрироваться
                </a>
            </div>
        </form>
    </div>
@endsection

@section('styles')
<style>
    .form-check-input {
        margin-right: 0.5rem;
    }
    
    .form-check-label {
        cursor: pointer;
    }
    
    .auth-divider {
        border: none;
        border-top: 1px solid #ddd;
        margin: 1.5rem 0;
        text-align: center;
    }
    
    .auth-divider span {
        background: white;
        padding: 0 1rem;
        color: #666;
        position: relative;
        top: -0.7rem;
    }
</style>
@endsection