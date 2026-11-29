<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;    

class HomeController extends Controller
{
    public function index(): View
    {
        $recommendedMenus = Menu::where('is_recommended', true)
            ->orderBy('id_menu')
            ->take(3)
            ->get();

        // Cadangan jika menu bertanda recommended kurang dari 3
        if ($recommendedMenus->count() < 3) {
            $ids = $recommendedMenus->pluck('id_menu');
            $extra = Menu::whereNotIn('id_menu', $ids)
                ->orderBy('id_menu')
                ->take(3 - $recommendedMenus->count())
                ->get();

            $recommendedMenus = $recommendedMenus->concat($extra);
        }

        return view('welcome', compact('recommendedMenus'));
    }//
}
