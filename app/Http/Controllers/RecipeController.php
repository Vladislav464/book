<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RecipeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index(Request $request)
    {
        $categoryId = $request->input('category');
        
        $recipes = Recipe::query()
            ->where('is_published', true)
            ->when($categoryId, function($query) use ($categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->with('category', 'user')
            ->latest()
            ->paginate(12);
        
        $categories = Category::withCount(['recipes' => function($query) {
            $query->where('is_published', true);
        }])->get();
        
        return view('recipes.index', compact('recipes', 'categories'));
    }

    public function show($id)
    {
        $recipe = Recipe::with(['user', 'category', 'comments.user'])->findOrFail($id);
        
        if (!$recipe->is_published && (!Auth::check() || (Auth::id() != $recipe->user_id && !Auth::user()->is_admin))) {
            abort(404);
        }
        
        $recipe->increment('views');
        
        return view('recipes.show', compact('recipe'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|max:255',
        'description' => 'required',
        'ingredients' => 'required',
        'instructions' => 'required',
        'cooking_time' => 'required|integer|min:1',
        'servings' => 'required|integer|min:1',
        'difficulty' => 'required|in:easy,medium,hard',
        'category_id' => 'required|exists:categories,id',
        'image' => 'nullable|image|max:5120'
    ]);

    // Отладка - проверяем, приходит ли файл
    if ($request->hasFile('image')) {
        Log::info('File received:', [
            'name' => $request->file('image')->getClientOriginalName(),
            'size' => $request->file('image')->getSize(),
            'mime' => $request->file('image')->getMimeType()
        ]);
        
        $image = $request->file('image');
        $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('recipes', $filename, 'public');
        
        Log::info('File stored:', [
            'path' => $path,
            'full_path' => storage_path('app/public/' . $path)
        ]);
        
        $validated['image'] = $path;
    } else {
        Log::info('No file received in request');
    }

    $validated['user_id'] = Auth::id();
    $validated['is_published'] = Auth::user()->is_admin ? true : false;
    $validated['slug'] = Str::slug($request->title);

    Recipe::create($validated);

    return redirect()->route('recipes.index')
        ->with('success', 'Рецепт успешно добавлен! ' . 
            (Auth::user()->is_admin ? '' : 'Он будет опубликован после проверки администратором.'));
}

    public function edit(Recipe $recipe)
    {
        // Проверка прав доступа
        if (Auth::id() != $recipe->user_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для редактирования этого рецепта');
        }
        
        $categories = Category::all();
        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, Recipe $recipe)
    {
        // Проверка прав доступа
        if (Auth::id() != $recipe->user_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для редактирования этого рецепта');
        }
        
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'ingredients' => 'required',
            'instructions' => 'required',
            'cooking_time' => 'required|integer|min:1',
            'servings' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:5120',
            'remove_image' => 'nullable|boolean'
        ]);
        
        // Удаление изображения
        if ($request->has('remove_image') && $recipe->image) {
            Storage::disk('public')->delete($recipe->image);
            $validated['image'] = null;
        }
        
        // Обновление изображения
        if ($request->hasFile('image')) {
            // Удаляем старое изображение
            if ($recipe->image) {
                Storage::disk('public')->delete($recipe->image);
            }
            
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($request->title) . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('recipes', $filename, 'public');
            $validated['image'] = $path;
        } else {
            unset($validated['image']); // Не обновляем изображение если не загружено новое
        }
        
        $validated['slug'] = Str::slug($request->title);
        
        $recipe->update($validated);
        
        return redirect()->route('recipes.show', $recipe)
            ->with('success', 'Рецепт успешно обновлен!');
    }

    public function destroy(Recipe $recipe)
    {
        // Проверка прав доступа
        if (Auth::id() != $recipe->user_id && !Auth::user()->is_admin) {
            abort(403, 'У вас нет прав для удаления этого рецепта');
        }
        
        // Удаляем изображение
        if ($recipe->image) {
            Storage::disk('public')->delete($recipe->image);
        }
        
        $recipe->delete();
        
        return redirect()->route('recipes.index')
            ->with('success', 'Рецепт успешно удален!');
    }

    public function addComment(Request $request, Recipe $recipe)
    {
        $request->validate([
            'content' => 'required|min:3',
            'rating' => 'required|integer|between:1,5'
        ]);

        $recipe->comments()->create([
            'content' => $request->content,
            'rating' => $request->rating,
            'user_id' => Auth::id()
        ]);

        return back()->with('success', 'Комментарий добавлен!');
    }
}