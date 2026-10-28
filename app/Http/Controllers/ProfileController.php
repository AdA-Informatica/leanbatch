<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $tasteProfile = auth()->user()->taste_profile ?? [];

        return view('profile', [
            'diet' => isset($tasteProfile['diet']) ? ucfirst($tasteProfile['diet']) : null,
            'preferences' => array_map('ucfirst', $tasteProfile['preferences'] ?? []),
        ]);
    }
}
