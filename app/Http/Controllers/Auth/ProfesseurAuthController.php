<?php
// app/Http/Controllers/Auth/ProfesseurAuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfesseurAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
       $idProfesseur = $request->input('idprofesseur');
        $password = $request->input('password');
        $credentials = [
            'idprofesseur' => $idProfesseur,
            'password' => $password,
        ];

        if (Auth::guard('professeur')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/professeur/dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('professeur')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/professeur/login');
    }
}