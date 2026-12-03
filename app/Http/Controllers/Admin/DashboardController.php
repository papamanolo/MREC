<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Guide;
use App\Models\Tool;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'guideCount' => Guide::count(),
            'publishedCount' => Guide::published()->count(),
            'categoryCount' => Category::count(),
            'toolCount' => Tool::count(),
            'recentGuides' => Guide::with('category')->latest()->take(5)->get(),
        ]);
    }

    public function lists()
    {
        return view('admin.listas', [
            'guideCount' => Guide::count(),
            'categoryCount' => Category::count(),
            'toolCount' => Tool::count(),
        ]);
    }
}
