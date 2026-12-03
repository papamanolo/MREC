<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Guide;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('inicio', [
            'categories' => Category::withCount(['guides' => fn ($query) => $query->published()])
                ->orderBy('name')
                ->get(),
            'featuredGuides' => Guide::published()
                ->with('category')
                ->latest()
                ->take(4)
                ->get(),
            'guideCount' => Guide::published()->count(),
        ]);
    }
}
