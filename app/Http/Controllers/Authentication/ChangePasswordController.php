<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChangePasswordController extends Controller
{
    public function show(): View
    {
        return view('change-password');
    }

    public function update(Request $request): RedirectResponse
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

        return redirect()
            ->route('profile')
            ->with('success', 'Wachtwoord succesvol gewijzigd!');
    }
}
