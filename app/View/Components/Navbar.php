<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class Navbar extends Component
{
    /**
     * Variables.
     */
    public array $items;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->items = array_map(fn(array $item) => [
            ...$item,
            'href' => Route::has($item['route']) ? route($item['route']) : '#',
            'active' => request()->routeIs($item['route']),
            'end' => $item['end'] ?? false,
        ], [
            [
                'route' => 'home',
                'label' => 'Home',
                'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75',
            ],
            [
                'route' => 'weekly-menu',
                'label' => 'Weekmenu',
                'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0V11.25A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
            ],
            [
                'route' => 'recipes',
                'label' => 'Recepten',
                'icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.836l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.87-4.804 2.182-7.43a1.125 1.125 0 00-1.11-1.32H5.106M7.5 14.25L5.106 5.272M6 18.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z',
            ],
            [
                'route' => 'ingredients',
                'label' => 'Ingrediënten',
                'icon' => 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z',
            ],
            [
                'route' => 'tags',
                'label' => 'Tags',
                'icon' => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z M6 6h.008v.008H6V6z',
            ],
            [
                'route' => 'recommendations',
                'label' => 'Aanbevelingen',
                'icon' => 'M9.813 15.904 9 18l-.813-2.096a4.5 4.5 0 0 0-2.591-2.592L3.5 12.5l2.096-.813a4.5 4.5 0 0 0 2.591-2.592L9 7l.813 2.095a4.5 4.5 0 0 0 2.591 2.592L14.5 12.5l-2.096.812a4.5 4.5 0 0 0-2.591 2.592ZM19 3v4m2-2h-4M18 17v4m2-2h-4',
            ],
            [
                'route' => 'scan',
                'label' => 'Scannen',
                'icon' => 'M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z',
            ],
            [
                'route' => 'profile',
                'label' => 'Profiel',
                'icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
                'end' => true,
            ],
        ]);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
