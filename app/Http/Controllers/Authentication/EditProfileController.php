<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditProfileController extends Controller
{
    public function show(): View
    {
        return view('edit-profile', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|max:255',
            'insertion' => 'nullable|max:50',
            'last_name' => 'required|max:255',
            'date_of_birth' => 'required|date',
            'prep_day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'email' => 'required|email|unique:' . Account::class . ',email,' . $user->id,
            'username' => 'required|max:50|unique:' . Account::class . ',username,' . $user->id,
        ], [
            'required' => 'Dit veld is verplicht.',
            'max' => 'Maximaal :max tekens toegestaan.',
            'date' => 'Vul een geldige datum in.',
            'email' => 'Vul een geldig e-mailadres in.',
            'email.unique' => 'Dit e-mailadres is al in gebruik.',
            'username.unique' => 'Deze gebruikersnaam is al in gebruik.',
            'prep_day.in' => 'Kies een geldige prepdag.',
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile')
            ->with('success', 'Gegevens succesvol bijgewerkt!');
    }
}
