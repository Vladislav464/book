<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MealPlanController extends Controller
{
    public function index()
    {
        $mealPlans = Auth::user()->mealPlans()->latest()->paginate(10);
        return view('meal-plans.index', compact('mealPlans'));
    }

    public function create()
    {
        $recipes = Recipe::where('is_published', true)->get();
        return view('meal-plans.create', compact('recipes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'days' => 'required|array',
            'days.*' => 'array'
        ]);

        $validated['user_id'] = Auth::id();
        $validated['days'] = json_encode($validated['days']);

        MealPlan::create($validated);

        return redirect()->route('meal-plans.index')
            ->with('success', 'План питания создан успешно!');
    }

    public function show(MealPlan $mealPlan)
    {
        $this->authorize('view', $mealPlan);
        
        $recipes = Recipe::whereIn('id', collect($mealPlan->days)->flatten()->filter())
            ->get()
            ->keyBy('id');

        return view('meal-plans.show', compact('mealPlan', 'recipes'));
    }

    public function exportPdf(MealPlan $mealPlan)
    {
        $this->authorize('view', $mealPlan);
        
        // Здесь будет логика экспорта в PDF
        // Можно использовать библиотеку dompdf или laravel-dompdf
        
        return response()->download($pdfPath);
    }
}