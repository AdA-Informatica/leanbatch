<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Models\Account;
use Illuminate\Support\Facades\Request;

class LoginController extends Controller
{
    public function __invoke()
    {
        Account::create([
            'first_name' => 'Boris',
            'insertion' => null,
            'last_name' => 'Kole',
            'date_of_birth' => '2006-09-30',
            'email' => 'boris.kole@example.com',
            'username' => 'boris.kole',
            'password' => bcrypt('password'),
        ]);
    }
}
