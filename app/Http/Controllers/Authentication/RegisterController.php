<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function __construct(
        private readonly Request $request,
    ) {
    }

    public function __invoke(): RedirectResponse
    {
        $validated = $this->request->validate([
            'first_name'    => 'required|max:255',
            'insertion'     => 'nullable|max:50',
            'last_name'     => 'required|max:255',
            'date_of_birth' => 'required|date',
            'prep_day'      => 'required',
            'email'         => 'required|email|unique:' . Account::class . ',email',
            'username'      => 'required|max:50|unique:' . Account::class . ',username',
            'password'      => 'required|min:6',
        ], [
            'required'        => 'Dit veld is verplicht.',
            'max'             => 'Maximaal :max tekens toegestaan.',
            'date'            => 'Vul een geldige datum in.',
            'email'           => 'Vul een geldig e-mailadres in.',
            'email.unique'    => 'Dit e-mailadres is al in gebruik.',
            'username.unique' => 'Deze gebruikersnaam is al in gebruik.',
            'password.min'    => 'Het wachtwoord moet minimaal :min tekens bevatten.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        Auth::login(Account::create($validated));
        $this->request->session()->regenerate();

        return redirect()->intended('/');
    }
}
