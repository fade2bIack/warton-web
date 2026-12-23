<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        $categories = Category::orderBy('name')->get();

        $menus = Menu::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $escaped = addcslashes($search, '%_\\');
                $query->where(function ($subQuery) use ($escaped) {
                    $subQuery->where('name', 'like', "%{$escaped}%")
                        ->orWhere('description', 'like', "%{$escaped}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', function ($subQuery) use ($categorySlug) {
                    $subQuery->where('slug', $categorySlug);
                });
            })
            ->orderByRaw("CASE status WHEN 'tersedia' THEN 1 WHEN 'menipis' THEN 2 WHEN 'habis' THEN 3 ELSE 4 END")
            ->orderByDesc('is_featured')
            ->orderByDesc('views_count')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('pages.menu', compact('menus', 'categories', 'search', 'categorySlug'));
    }
}