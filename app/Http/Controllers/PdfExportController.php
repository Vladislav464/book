<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfExportController extends Controller
{
    public function exportRecipe(Recipe $recipe)
    {
        $pdf = Pdf::loadView('pdf.recipe', compact('recipe'));
        return $pdf->download("{$recipe->slug}.pdf");
    }

    public function exportShoppingList(Request $request)
    {
        $recipeIds = $request->input('recipes', []);
        $recipes = Recipe::whereIn('id', $recipeIds)->get();
        
        $ingredients = [];
        foreach ($recipes as $recipe) {
            $lines = explode("\n", $recipe->ingredients);
            foreach ($lines as $line) {
                $line = trim($line);
                if (!empty($line)) {
                    $ingredients[] = $line;
                }
            }
        }
        
        $pdf = Pdf::loadView('pdf.shopping-list', compact('ingredients', 'recipes'));
        return $pdf->download('shopping-list.pdf');
    }
}