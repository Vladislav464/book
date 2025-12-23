<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\PdfExportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Публичные маршруты
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Рецепты - публичные
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
Route::get('/search', [SearchController::class, 'search'])->name('search');

// ВАЖНО: Специфичные маршруты должны быть ДО динамических
Route::get('/recipes/create', [RecipeController::class, 'create'])
    ->name('recipes.create')
    ->middleware('auth');

// Динамический маршрут для просмотра рецепта (должен быть ПОСЛЕ create)
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');

// Аутентификация (стандартные маршруты Laravel)
Auth::routes();

// Защищенные маршруты (только для авторизованных)
Route::middleware(['auth'])->group(function () {
    // Создание рецептов
    Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');

    // Редактирование рецептов
    Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
    Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
    
    // Комментарии
    Route::post('/recipes/{recipe}/comments', [RecipeController::class, 'addComment'])->name('recipes.comments.store');
    
    // Избранное
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/recipes/{recipe}/favorite', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    
    // Лайки
    Route::post('/recipes/{recipe}/like', [LikeController::class, 'toggle'])->name('likes.toggle');
    
    // Подписки
    Route::get('/feed', [SubscriptionController::class, 'feed'])->name('subscriptions.feed');
    Route::post('/authors/{author}/subscribe', [SubscriptionController::class, 'toggle'])->name('subscriptions.toggle');
    
    // План питания
    Route::prefix('meal-plans')->name('meal-plans.')->group(function () {
        Route::get('/', [MealPlanController::class, 'index'])->name('index');
        Route::get('/create', [MealPlanController::class, 'create'])->name('create');
        Route::post('/', [MealPlanController::class, 'store'])->name('store');
        Route::get('/{mealPlan}', [MealPlanController::class, 'show'])->name('show');
        Route::get('/{mealPlan}/export', [MealPlanController::class, 'exportPdf'])->name('export');
    });
    
    // Экспорт PDF
    Route::post('/export/shopping-list', [PdfExportController::class, 'exportShoppingList'])->name('export.shopping-list');
    Route::get('/recipes/{recipe}/export', [PdfExportController::class, 'exportRecipe'])->name('recipes.export');
});

// Админ-панель (только для админов)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/recipes', [AdminController::class, 'recipes'])->name('recipes');
    Route::post('/recipes/{recipe}/publish', [AdminController::class, 'publishRecipe'])->name('recipes.publish');
    Route::post('/recipes/{recipe}/unpublish', [AdminController::class, 'unpublishRecipe'])->name('recipes.unpublish');
    Route::delete('/recipes/{recipe}', [AdminController::class, 'deleteRecipe'])->name('recipes.delete');
    
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
    
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/toggle-admin', [AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
    
    Route::get('/statistics', [AdminController::class, 'statistics'])->name('statistics');
});

// Дебаг-маршруты (можно удалить в продакшене)
Route::get('/debug-routes', function() {
    echo "<h1>Доступные маршруты</h1>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Method</th><th>URI</th><th>Name</th><th>Action</th></tr>";
    
    foreach (Route::getRoutes() as $route) {
        echo "<tr>";
        echo "<td>" . implode('|', $route->methods()) . "</td>";
        echo "<td>" . $route->uri() . "</td>";
        echo "<td>" . ($route->getName() ?: '-') . "</td>";
        echo "<td>" . $route->getActionName() . "</td>";
        echo "</tr>";
    }
    echo "</table>";
});

