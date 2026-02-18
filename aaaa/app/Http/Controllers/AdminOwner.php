<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\cita;
use App\Models\Owner;
use App\Models\Veterinary;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Validator;
use App\Mail\BienvenidaOwner;
use Illuminate\Support\Facades\Mail;

class AdminOwner extends Controller
{

    public function editOwner($owner)
    {
        $owner = Owner::find($owner);
        return view('usuarios.Owner.editowner', compact('owner'));
    }
    public function ownerMore($owner)
    {
        $owner = Owner::find($owner);
        $mascotas = Pet::where('owner_id', $owner->id)->paginate(6);
        $citas = cita::where('id_owner', $owner->id)->latest()->paginate(4);
        return view('usuarios.Owner.OwnerMore', compact('owner', 'mascotas', 'citas'));
    }

    public function updateOwner(Request $request, $owner)
    {
        $owner = Owner::find($owner);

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
            return redirect()->route('error')->with('error', 'El usuario o veterinario ya se encuentra registrado con esos datos');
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
        return redirect()->route('user')->with('success', 'Dueño actualizado correctamente');
    }
    public function deleteOwner($owner)
    {
        $owner = Owner::find($owner);
        $owner->delete();
        return redirect()->route('user');
    }
    public function createOwner(Request $request)
    {


        $owner = new Owner();
        $existingOwner = Owner::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();
        $vetExists = Veterinary::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();

        if ($existingOwner || $vetExists) {
            return redirect()->route('error')->with('error', 'El usuario o veterinario ya se encuentra registrado con esos datos');
        }
        $owner->nombre = $request->nombre;
        $owner->apellido = $request->apellido;
        $owner->cedula = $request->cedula;
        $owner->telefono = $request->telefono;
        $owner->correo = $request->correo;
        $owner->direccion = $request->direccion;
        $owner->password = Hash::make($request->password);
        $owner->save();

        Mail::to($owner->correo)->send(new BienvenidaOwner($owner, $request->password));
        return redirect()->route('user')->with('success', 'Dueño creado correctamente');
    }
}
