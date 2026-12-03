<?php

namespace App\Http\Controllers;

use App\Models\Tool;

class PageController extends Controller
{
    public function tools()
    {
        $tools = Tool::withCount('guides')->orderBy('name')->get();

        return view('paginas.herramientas', compact('tools'));
    }
}
