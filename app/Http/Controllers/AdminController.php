<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\User;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $stats = [
            'total_recipes' => Recipe::count(),
            'published_recipes' => Recipe::where('is_published', true)->count(),
            'pending_recipes' => Recipe::where('is_published', false)->count(),
            'total_users' => User::count(),
            'total_categories' => Category::count(),
            'total_comments' => Comment::count(),
        ];

        $recentRecipes = Recipe::with(['user', 'category'])
            ->latest()
            ->take(10)
            ->get();

        $recentUsers = User::withCount('recipes')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRecipes', 'recentUsers'));
    }

    public function recipes(Request $request)
    {
        $query = Recipe::with(['user', 'category']);
        
        // Фильтрация
        if ($request->has('status')) {
            if ($request->status == 'published') {
                $query->where('is_published', true);
            } elseif ($request->status == 'pending') {
                $query->where('is_published', false);
            }
        }
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $recipes = $query->latest()->paginate(20);
        $categories = Category::all();
        
        return view('admin.recipes.index', compact('recipes', 'categories'));
    }

    public function publishRecipe(Recipe $recipe)
    {
        $recipe->update(['is_published' => true]);
        
        return back()->with('success', 'Рецепт успешно опубликован!');
    }

    public function unpublishRecipe(Recipe $recipe)
    {
        $recipe->update(['is_published' => false]);
        
        return back()->with('success', 'Рецепт снят с публикации!');
    }

    public function deleteRecipe(Recipe $recipe)
    {
        $recipe->delete();
        
        return back()->with('success', 'Рецепт успешно удален!');
    }

    public function categories()
    {
        $categories = Category::withCount('recipes')->latest()->paginate(20);
        
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories|max:255',
            'color' => 'required|max:7'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'color' => $request->color
        ]);

        return back()->with('success', 'Категория успешно создана!');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
            'color' => 'required|max:7'
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'color' => $request->color
        ]);

        return back()->with('success', 'Категория успешно обновлена!');
    }

    public function deleteCategory(Category $category)
    {
        // Проверяем, есть ли рецепты в категории
        if ($category->recipes()->count() > 0) {
            return back()->with('error', 'Нельзя удалить категорию, в которой есть рецепты!');
        }
        
        $category->delete();
        
        return back()->with('success', 'Категория успешно удалена!');
    }

    public function users()
    {
        $users = User::withCount('recipes')->latest()->paginate(20);
        
        return view('admin.users.index', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        // Нельзя изменить роль самому себе
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Вы не можете изменить свою собственную роль!');
        }
        
        $user->update(['is_admin' => !$user->is_admin]);
        
        $status = $user->is_admin ? 'администратором' : 'пользователем';
        return back()->with('success', "Пользователь теперь {$status}!");
    }

    public function statistics()
    {
        // Статистика по месяцам
        $monthlyStats = Recipe::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(views) as views')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // Популярные категории
        $popularCategories = Category::withCount('recipes')
            ->orderBy('recipes_count', 'desc')
            ->take(10)
            ->get();

        // Активные пользователи
        $activeUsers = User::withCount('recipes')
            ->orderBy('recipes_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.statistics', compact('monthlyStats', 'popularCategories', 'activeUsers'));
    }
}