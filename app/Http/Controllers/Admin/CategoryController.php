<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('guides')->orderBy('name')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return $this->form(new Category, 'Crear categoría');
    }

    public function store(Request $request)
    {
        $category = Category::create($this->validated($request));

        return redirect()->route('admin.categories.edit', $category)->with('success', 'La categoría se creó.');
    }

    public function edit(Category $category)
    {
        return $this->form($category, 'Editar categoría');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.edit', $category)->with('success', 'Los cambios se guardaron.');
    }

    public function destroy(Category $category)
    {
        if ($category->guides()->exists()) {
            return back()->with('error', 'No puedes eliminar una categoría que todavía tiene guías.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'La categoría se eliminó.');
    }

    private function form(Category $category, string $title)
    {
        return view('admin.categories.form', compact('category', 'title'));
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
