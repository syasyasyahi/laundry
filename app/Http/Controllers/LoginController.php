<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    // public function actionLogin(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');
    //     if (Auth::attempt($credentials) && Auth::user()->id_level === 1) {
    //         $request->session()->regenerate();
    //         return redirect()->intended('dashboard-admin');
    //     } elseif (Auth::attempt($credentials) && Auth::user()->id_level === 2) {
    //         $request->session()->regenerate();
    //         return redirect()->intended('dashboard-operator');
    //     } else {
    //         $request->session()->regenerate();
    //         return redirect()->intended('dashboard-pimpinan');
    //     }

    //     // Alert::warning('Ooppss', 'Invalid Credentials');
    //     // return back()->withInput($request->only('email'));
    // }

    public function actionLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Cek login dulu
        if (!Auth::attempt($credentials)) {
            return back()
                ->with('error', 'Email or Password is wrong 🧼')
                ->withInput();
        }

        // Jika login berhasil
        $request->session()->regenerate();

        // Cek role
        if (Auth::user()->id_level === 1) {
            return redirect()
                ->to('dashboard-admin')
                ->with('success', 'Login success! Welcome, Admin 🧺');
        }

        if (Auth::user()->id_level === 2) {
            return redirect()
                ->to('dashboard-operator')
                ->with('success', 'Login success! Welcome, Operator 🧺');
        }

        // if (Auth::user()->id_level === 3) {
        //     return redirect()
        //         ->intended('dashboard-pimpinan')
        //         ->with('success', 'Login success! Welcome, Leader 🧺');
        // }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->to('/');
    }

}

