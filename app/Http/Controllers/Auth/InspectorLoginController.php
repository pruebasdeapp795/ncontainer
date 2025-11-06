<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InspectorLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login-inspector.auth');
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('inspector')->attempt(array_merge($credentials, ['role' => 'inspector']))) {
            return redirect()->intended('/inspector/dashboard');
        }

        return back()->withErrors(['username' => 'Credenciales invalidas']);

    }

    public function logout()
    {
        Auth::guard('inspector')->logout();
        return redirect('/login/inspector');
    }



}
