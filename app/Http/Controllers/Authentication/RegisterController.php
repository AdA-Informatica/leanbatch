<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Services\Recommendation\RecipeTasteProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function __construct(
        private readonly Request $request,
    ) {
    }

    public function __invoke(): RedirectResponse
    {
        $validated = $this->request->validate([
            'first_name'      => 'required|max:255',
            'insertion'       => 'nullable|max:50',
            'last_name'       => 'required|max:255',
            'date_of_birth'   => 'required|date',
            'prep_day'        => 'required',
            'email'           => 'required|email|unique:' . Account::class . ',email',
            'username'        => 'required|max:50|unique:' . Account::class . ',username',
            'password'        => 'required|min:6',
            'diet'            => ['nullable', Rule::in(RecipeTasteProfileService::DIETS)],
            'preferences'     => 'nullable|array|max:100',
            'preferences.*'   => 'string|max:50',
        ], [
            'required'        => 'Dit veld is verplicht.',
            'max'             => 'Maximaal :max tekens toegestaan.',
            'date'            => 'Vul een geldige datum in.',
            'email'           => 'Vul een geldig e-mailadres in.',
            'email.unique'    => 'Dit e-mailadres is al in gebruik.',
            'username.unique' => 'Deze gebruikersnaam is al in gebruik.',
            'password.min'    => 'Het wachtwoord moet minimaal :min tekens bevatten.',
            'diet.in'         => 'Kies een geldig dieet.',
            'preferences.max' => 'Je kunt maximaal :max voorkeuren kiezen.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $tasteProfile = array_filter([
            'diet'        => $validated['diet'] ?? null,
            'preferences' => $validated['preferences'] ?? [],
        ]);

        unset($validated['diet'], $validated['preferences']);

        if ($tasteProfile !== []) {
            $validated['taste_profile'] = $tasteProfile;
        }

        Auth::login(Account::create($validated));
        $this->request->session()->regenerate();

        return redirect()->intended('/');
    }
}
