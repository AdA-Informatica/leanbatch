<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class PythonController extends Controller
{
    /**
     * @throws ConnectionException
     */
    public function index()
    {
        $response = Http::get('http://127.0.0.1:5000/test');

        return $response->json();
    }
}
