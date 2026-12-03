<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Guide;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GuideController extends Controller
{
    public function index()
    {
        $guides = Guide::with('category')->latest()->paginate(12);

        return view('admin.guides.index', compact('guides'));
    }

    public function create()
    {
        return $this->form(new Guide, 'Crear guía');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $steps = $data['steps'];
        $toolIds = $data['tool_ids'] ?? [];
        unset($data['steps'], $data['tool_ids']);
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        $guide = DB::transaction(function () use ($data, $steps, $toolIds) {
            $guide = Guide::create($data);
            $this->saveSteps($guide, $steps);
            $guide->tools()->sync($toolIds);

            return $guide;
        });

        return redirect()->route('admin.guides.edit', $guide)->with('success', 'La guía se creó correctamente.');
    }

    public function edit(Guide $guide)
    {
        $guide->load('steps', 'tools');

        return $this->form($guide, 'Editar guía');
    }

    public function update(Request $request, Guide $guide)
    {
        $data = $this->validated($request, $guide);
        $steps = $data['steps'];
        $toolIds = $data['tool_ids'] ?? [];
        unset($data['steps'], $data['tool_ids']);
        $data['is_published'] = (bool) ($data['is_published'] ?? false);

        DB::transaction(function () use ($guide, $data, $steps, $toolIds) {
            $guide->update($data);
            $guide->steps()->delete();
            $this->saveSteps($guide, $steps);
            $guide->tools()->sync($toolIds);
        });

        return redirect()->route('admin.guides.edit', $guide)->with('success', 'Los cambios se guardaron.');
    }

    public function destroy(Guide $guide)
    {
        $guide->delete();

        return redirect()->route('admin.guides.index')->with('success', 'La guía se eliminó.');
    }

    private function form(Guide $guide, string $title)
    {
        $categories = Category::orderBy('name')->get();
        $tools = Tool::orderBy('name')->get();

        return view('admin.guides.form', compact('guide', 'title', 'categories', 'tools'));
    }

    private function validated(Request $request, ?Guide $guide = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:200', 'alpha_dash', Rule::unique('guides', 'slug')->ignore($guide)],
            'excerpt' => ['required', 'string', 'max:280'],
            'introduction' => ['required', 'string', 'max:5000'],
            'level' => ['required', Rule::in(['principiante', 'intermedio', 'avanzado'])],
            'duration_minutes' => ['required', 'integer', 'between:1,1440'],
            'is_published' => ['nullable', 'boolean'],
            'steps' => ['required', 'array', 'min:1', 'max:30'],
            'steps.*' => ['required', 'string', 'max:2000'],
            'tool_ids' => ['nullable', 'array'],
            'tool_ids.*' => ['integer', 'distinct', 'exists:tools,id'],
        ]);
    }

    private function saveSteps(Guide $guide, array $steps): void
    {
        foreach (array_values($steps) as $position => $body) {
            $guide->steps()->create([
                'position' => $position + 1,
                'title' => 'Paso '.($position + 1),
                'body' => trim($body),
            ]);
        }
    }
}
