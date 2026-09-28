<?php

namespace App\Livewire;

use App\Services\HomeDataService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Home extends Component
{
    public function render(HomeDataService $data)
    {
        return view('livewire.home', [
            'prepDay'  => $data->nextPrepDay(),
            'recipes'  => $data->weekRecipes(),
            'products' => $data->suggestedProducts(),
        ]);
    }
}
