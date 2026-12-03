<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ToolController extends Controller
{
    public function index()
    {
        $tools = Tool::withCount('guides')->orderBy('name')->paginate(15);

        return view('admin.tools.index', compact('tools'));
    }

    public function create()
    {
        return $this->form(new Tool, 'Agregar herramienta');
    }

    public function store(Request $request)
    {
        $tool = Tool::create($this->validated($request));

        return redirect()->route('admin.tools.edit', $tool)->with('success', 'La herramienta se agregó.');
    }

    public function edit(Tool $tool)
    {
        return $this->form($tool, 'Editar herramienta');
    }

    public function update(Request $request, Tool $tool)
    {
        $tool->update($this->validated($request, $tool));

        return redirect()->route('admin.tools.edit', $tool)->with('success', 'Los cambios se guardaron.');
    }

    public function destroy(Tool $tool)
    {
        $tool->delete();

        return redirect()->route('admin.tools.index')->with('success', 'La herramienta se eliminó.');
    }

    private function form(Tool $tool, string $title)
    {
        return view('admin.tools.form', compact('tool', 'title'));
    }

    private function validated(Request $request, ?Tool $tool = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', 'alpha_dash', Rule::unique('tools', 'slug')->ignore($tool)],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
