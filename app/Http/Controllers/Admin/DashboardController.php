<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Menu;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMenus = Menu::count();
        $availableMenus = Menu::where('status', 'tersedia')->count();
        $lowMenus = Menu::where('status', 'menipis')->count();
        $outMenus = Menu::where('status', 'habis')->count();
        $featuredMenusCount = Menu::where('is_featured', true)->count();
        $totalCategories = Category::count();

        $totalIngredients = Ingredient::count();
        $outOfStockIngredientsCount = Ingredient::where('current_stock', '<=', 0)->count();
        $lowIngredientsCount = Ingredient::where('current_stock', '>', 0)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->count();

        $alertIngredients = Ingredient::where(function ($query) {
            $query->where('current_stock', '<=', 0)
                ->orWhereColumn('current_stock', '<=', 'min_stock');
        })
            ->orderByRaw('CASE WHEN current_stock <= 0 THEN 0 ELSE 1 END')
            ->orderBy('current_stock')
            ->orderBy('name')
            ->take(6)
            ->get();

        $featuredMenus = Menu::with('category')
            ->where('is_featured', true)
            ->orderByDesc('views_count')
            ->orderBy('name')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'totalMenus',
            'availableMenus',
            'lowMenus',
            'outMenus',
            'featuredMenusCount',
            'totalCategories',
            'totalIngredients',
            'lowIngredientsCount',
            'outOfStockIngredientsCount',
            'alertIngredients',
            'featuredMenus'
        ));
    }
}