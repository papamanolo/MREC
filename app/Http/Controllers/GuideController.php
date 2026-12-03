<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $guides = Guide::published()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('guias.indice', compact('guides', 'search'));
    }

    public function show(string $slug)
    {
        $guide = Guide::published()
            ->with(['category', 'steps', 'tools'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedGuides = Guide::published()
            ->with('category')
            ->where('category_id', $guide->category_id)
            ->where('id', '!=', $guide->id)
            ->take(3)
            ->get();

        return view('guias.detalle', compact('guide', 'relatedGuides'));
    }
}
