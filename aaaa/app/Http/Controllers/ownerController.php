<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\veterinary;
use App\Models\pet;
use App\Models\cita;
use App\Models\Owner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Mail\BienvenidaOwner;
use Illuminate\Support\Facades\Mail;

class ownerController extends Controller
{
    public function showRegister()
    {
        return view('auth.register_owner');
    }
    public function acountOwner()
    {
        $citas = cita::where('id_owner', Auth::guard('owner')->user()->id)->get();
        $owner = Auth::guard('owner')->user();
        $mascotas = pet::where('owner_id', $owner->id)->take(6)->get();
        return view('configuraciones.acount', compact('owner', 'mascotas', 'citas'));
    }
    public function destroy($id)
    {
        $owner = Owner::findOrFail($id);
        $owner->delete();
        return redirect()->route('home');
    }
    public function edit($id)
    {
        $owner = Owner::findOrFail($id);
        return view('owner.editacountowner', compact('owner'));
    }
    public function update(Request $request, $id)
    {
        $owner = Owner::find($id);

        $ownerExists = Owner::where('id', '!=', $owner->id)
            ->where(function ($query) use ($request) {
                $query->where('cedula', $request->cedula)
                    ->orWhere('correo', $request->correo);
            })->first();
        $vetExists = Veterinary::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();

        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'apellido' => 'required',
            'cedula' => 'required',
            'telefono' => 'required',
            'correo' => 'required',
            'direccion' => 'required',
        ]);

        if ($ownerExists || $vetExists || $validator->fails()) {
            return redirect()->route('general.error')->with('error', 'El usuario o veterinario ya se encuentra registrado con esos datos');
        }

        $owner->nombre = $request->nombre;
        $owner->apellido = $request->apellido;
        $owner->cedula = $request->cedula;
        $owner->telefono = $request->telefono;
        $owner->correo = $request->correo;
        $owner->direccion = $request->direccion;
        if ($request->password) {
            $owner->password = Hash::make($request->password);
        } else {
            $owner->password = $owner->password;
        }
        $owner->save();
        return redirect()->route('acountOwner')->with('success', 'Datos actualizados correctamente');
    }
    public function store(Request $request)
    {

        if (empty($request->all())) {
            return redirect()->route('login');
        }
        $validator = Validator::make($request->all(), [
            'nombre'   => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'cedula'   => 'required|integer|unique:owner,cedula',
            'telefono' => 'required|string',
            'correo'   => 'required|email|unique:owner,correo',
            'direccion' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->route('general.error')->with('error', 'El usuario ya se encuentra registrado con esos datos');
        }

        $ownerExists = Owner::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();

        $vetExists = veterinary::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();

        if ($ownerExists || $vetExists) {
            return redirect()->route('general.error')->with('error', 'El usuario ya se encuentra registrado con esos datos');
        }

        $owner = Owner::create([
            'nombre'    => $request->nombre,
            'apellido'  => $request->apellido,
            'cedula'    => $request->cedula,
            'telefono'  => $request->telefono,
            'correo'    => $request->correo,
            'direccion' => $request->direccion,
            'password'  => Hash::make($request->password),
        ]);

        if (Auth::guard('owner')->attempt(['correo' => $request->correo, 'password' => $request->password])) {
            return redirect()->route('login')->with('success', 'Te has registrado con éxito');
        }
        Mail::to($owner->correo)->send(new BienvenidaOwner($owner, $request->password));

        return redirect()->route('login')->with('success', 'Te has registrado con éxito');
    }
    public function index()
    {
        $owner = Auth::guard('owner')->user();
        $mascotas = pet::where('owner_id', $owner->id)->take(6)->get();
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
            return redirect()->route('owner');
        }
        return back()->withErrors(['message' => 'Credenciales incorrectas']);
    }
}
