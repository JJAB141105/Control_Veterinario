<?php

namespace App\Http\Controllers;

use App\Models\pet;
use App\Models\cita;
use Illuminate\Http\Request;
use App\Models\Tratamiento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminPet extends Controller
{
    public function more($id)
    {
        $pet = pet::find($id);
        if (!$pet) {
            return redirect()->route('error', 'Tal parece que no se a podido encontrar la mascota');
        }
        $citas = cita::where('id_pet', '=', $pet->id)->get();
        $citaIds = $citas->pluck('id');
        $tratamientos = Tratamiento::whereIn('id_cita', $citaIds)->get();

        return view('usuarios.Owner.PetMore', compact('pet', 'citas', 'tratamientos'));
    }

    public function edit($id)
    {
        $pet = pet::find($id);
        if (!$pet) {
            return redirect()->route('error', 'Tal parece que no se a podido encontrar la mascota');
        }
        $species = \App\Models\species::all();
        return view('usuarios.Owner.PetEdit', compact('pet', 'species'));
    }

    public function update(Request $request, $id)
    {
        $pet = pet::find($id);
        if ($pet->isDirty()) {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required',
                'edad' => 'required',
                'genero' => 'required',
                'raza' => 'required',
                'peso' => 'required',
                'altura' => 'required',
                'padecimiento' => 'required',
                'fecha_nacimiento' => 'required',
            ]);
            if ($validator->fails()) {
                return redirect()->route('error', 'Tal parece que hay errores en los datos ingresados');
            }
        }
        $pet->nombre = $request->nombre;
        $pet->edad = $request->edad;
        $pet->genero = $request->genero;
        $pet->raza = $request->raza;
        $pet->peso = $request->peso;
        $pet->altura = $request->altura;
        $pet->padecimiento = $request->padecimiento;
        $pet->fecha_nacimiento = $request->fecha_nacimiento;

        $pet->save();

        return redirect()->route('user.ownerMore', $pet->owner_id);
    }
}
