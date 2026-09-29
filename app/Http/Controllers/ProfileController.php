<?php

namespace App\Http\Controllers;

class ProfileController extends Controller
{
    public function show()
    {
        $user = (object) [
            'name' => 'Boris van der Meer',
            'initials' => 'B',
            'subtitle' => 'Sportief · meal prep enthousiast',
            'stats' => [
                'meals' => 24,
                'weeks' => 8,
                'products' => 42,
            ]
        ];

        return view('profile_page', compact('user'));
    }
}
