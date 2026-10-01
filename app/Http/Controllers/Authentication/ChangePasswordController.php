<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChangePasswordController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => 'required|min:6|confirmed',
        ], [
            'required' => 'Dit veld is verplicht.',
            'password.min' => 'Het wachtwoord moet minimaal 6 tekens bevatten.',
            'password.confirmed' => 'De wachtwoorden komen niet overeen.',
        ]);

        auth()->user()->update([
            'password' => $validated['password'],
        ]);

        return back()->with('success', 'Wachtwoord succesvol gewijzigd!');
    }
}
