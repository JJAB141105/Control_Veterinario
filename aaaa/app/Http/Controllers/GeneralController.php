<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Veterinary;
use App\Models\Owner;
use App\Models\species;

class GeneralController extends Controller
{
    public function storeLogin(Request $request)
    {
        $credentials = $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ]);


        if (Auth::guard('web')->attempt(['email' => $request->correo, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('admin');
        }


        if (Auth::guard('veterinary')->attempt(['correo' => $request->correo, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('veterinary.home');
        }

        if (Auth::guard('owner')->attempt(['correo' => $request->correo, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('owner');
        }

        return back()->withErrors([
            'correo' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->withInput($request->only('correo'));
    }
    public function logout(Request $request)
    {

        Auth::guard('web')->logout();
        Auth::guard('veterinary')->logout();
        Auth::guard('owner')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
    public function register()
    {
        return view('general.register');
    }
    public function general_error()
    {
        return view('general.error');
    }
    public function login()
    {
        return view('general.login');
    }
    public function home()
    {
        return view('general.welcome');
    }
    public function route()
    {
        return view('general.route');
    }
    public function problem()
    {
        return view('general.problem');
    }
}
