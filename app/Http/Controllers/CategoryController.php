<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['guides' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $guides = $category->guides()
            ->published()
            ->with('category')
            ->latest()
            ->paginate(9);

        return view('categories.show', compact('category', 'guides'));
    }
}
