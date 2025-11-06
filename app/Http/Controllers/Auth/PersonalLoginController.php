<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonalLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login-personal.auth');
    }

    public function login(Request $request)
    {
        $request->validate(['cedula' => 'required']);

        $cedula = $request->input('cedula');

        if (
            Auth::guard('personal')->attempt([
                'cedula' => $cedula,
                'password' => $cedula,
                'role' => 'personal'
            ])
        ) {
            return redirect()->intended('/personal/dashboard');
        }
        return back()->withErrors(['cedula' => 'Cédula inválida']);
    }

    
    public function logout(){
        Auth::guard('personal')->logout();
        return redirect('/login/personal');
    }
}
