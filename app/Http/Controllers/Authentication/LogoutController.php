<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;

class LogoutController extends Controller
{
    public function __invoke()
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/login');
    }
}
