<?php
// app/Http/Controllers/Auth/EtudiantAuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EtudiantAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $idEtudiant = $request->input('idetudiant');
        $password = $request->input('password');
        $credentials = [
            'idetudiant' => $idEtudiant,
            'password' => $password,
        ];

        if (Auth::guard('etudiant')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/etudiant/dashboard');
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('etudiant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/etudiant/login');
    }
}