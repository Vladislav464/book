<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckImageUpload
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            // Проверка типа файла
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($image->getMimeType(), $allowedTypes)) {
                return back()->withErrors(['image' => 'Допустимые форматы: JPG, PNG, GIF, WebP']);
            }
            
            // Проверка размера (5MB)
            if ($image->getSize() > 5242880) {
                return back()->withErrors(['image' => 'Максимальный размер файла: 5MB']);
            }
        }
        
        return $next($request);
    }
}