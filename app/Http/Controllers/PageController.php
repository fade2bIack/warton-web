<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $featuredMenus = Menu::where('is_featured', true)
            ->orderBy('id')
            ->take(4)
            ->get();

        return view('pages.home', compact('featuredMenus'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function location(): View
    {
        return view('pages.location');
    }
}