<?php

namespace App\Http\Controllers;

use App\Models\pet;
use App\Models\cita;
use Illuminate\Http\Request;
use App\Models\tratamiento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OwnerControllerPets extends Controller
{
    public function ownerpet(Request $request)
    {
        $owner = Auth::guard('owner')->user()->id;
        $pet = pet::where('owner_id', '=', $owner)->get();
        return view('owner.Pet.pet', compact('pet'));
    }
    public function storePet(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'edad' => 'required',
            'genero' => 'required',
            'especie' => 'required',
            'raza' => 'nullable',
            'peso' => 'nullable',
            'altura' => 'nullable',
            'padecimiento' => 'nullable',
            'fecha_nacimiento' => 'nullable',
        ]);
        if ($validator->fails()) {
            return redirect()->route('general.error')->with('error', 'Tal parece que hay errores en los datos ingresados');
        }
        $pet = new pet();
        $pet->nombre = $request->nombre;
        $pet->edad = $request->edad;
        $pet->genero = $request->genero;
        $pet->especie_id = $request->especie;
        $pet->raza = $request->raza;
        $pet->peso = $request->peso;
        $pet->altura = $request->altura;
        $pet->padecimiento = $request->padecimiento;
        $pet->fecha_nacimiento = $request->fecha_nacimiento;
        $pet->owner_id = Auth::guard('owner')->user()->id;
        $pet->save();
        return redirect()->route('owner.pet');
    }
    public function editPet($pet)
    {
        $pet = pet::find($pet);
        return view('owner.Pet.editPet', compact('pet'));
    }
    public function petMore($pet)
    {
        $pet = pet::find($pet);
        $citas = cita::where('id_pet', '=', $pet->id)->get();
        $citaIds = $citas->pluck('id');
        $tratamientos = tratamiento::whereIn('id_cita', $citaIds)->get();
        return view('owner.Pet.petMore', compact('pet', 'citas', 'tratamientos'));
    }
    public function updatePet(Request $request, $pet)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'edad' => 'required',
            'genero' => 'required',
            'especie' => 'required',
            'raza' => 'nullable',
            'peso' => 'nullable',
            'altura' => 'nullable',
            'padecimiento' => 'nullable',
            'fecha_nacimiento' => 'nullable',
        ]);
        if ($validator->fails()) {
            return redirect()->route('general.error')->with('error', 'Tal parece que hay errores en los datos ingresados');
        }
        $pet = pet::find($pet);
        $pet->nombre = $request->nombre;
        $pet->edad = $request->edad;
        $pet->genero = $request->genero;
        $pet->especie_id = $request->especie;
        $pet->raza = $request->raza;
        $pet->peso = $request->peso;
        $pet->altura = $request->altura;
        $pet->padecimiento = $request->padecimiento;
        $pet->fecha_nacimiento = $request->fecha_nacimiento;
        $pet->owner_id = Auth::guard('owner')->user()->id;
        $pet->save();
        return redirect()->route('owner.pet')->with('success', 'Mascota actualizada correctamente');
    }
    public function deletePet($pet)
    {
        $pet = pet::find($pet);
        $pet->delete();
        return redirect()->route('owner.pet');
    }
}
