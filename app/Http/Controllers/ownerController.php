<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\veterinary;
use App\Models\pet;
use App\Models\cita;
use App\Models\Owner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ownerController extends Controller
{
    public function showRegister()
    {
        return view('auth.register_owner');
    }
    public function About()
    {
        return view('general.About');
    }
    public function acountOwner()
    {
        $owner = Auth::guard('owner')->user();
        $mascotas = pet::where('owner_id', $owner->id)->get();
        return view('configuraciones.acount', compact('owner', 'mascotas'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cedula'   => 'required|integer|unique:owner,cedula',
            'telefono' => 'required|string',
            'correo'   => 'required|email|unique:owner,correo',
            'direccion' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $owner = Owner::create([
            'nombre'    => $request->nombre,
            'apellido'  => $request->apellido,
            'cedula'    => $request->cedula,
            'telefono'  => $request->telefono,
            'correo'    => $request->correo,
            'direccion' => $request->direccion,
            'password'  => Hash::make($request->password),
        ]);
        Auth::guard('owner')->login($owner);
        return view('owner.index');
    }
    public function index()
    {
        $owner = Auth::guard('owner')->user();
        $mascotas = pet::where('owner_id', $owner->id)->get();
        $citas = cita::where('id_owner', $owner->id)->paginate(3);
        if (!$owner) {
            return redirect()->route('owner.register');
        }
        return view('owner.index', compact('owner', 'mascotas', 'citas'));
    }
    public function login(Request $request)
    {
        $credentials = $request->only('correo', 'password');
        if (Auth::guard('owner')->attempt(['correo' => $request->correo, 'password' => $request->password])) {
            return view('owner.index');
        }
        return back()->withErrors(['message' => 'Credenciales incorrectas']);
    }
}
