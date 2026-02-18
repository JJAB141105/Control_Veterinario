<?php

namespace App\Http\Controllers;

use App\Models\tratamiento;
use Illuminate\Http\Request;
use App\Models\cita;
use App\Models\Veterinary;
use App\Models\pet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Mail\editCita;
use Illuminate\Support\Facades\Mail;

class AdminCitas extends Controller
{

    public function citas()
    {
        $citas = cita::orderBy('fecha', 'desc')->paginate(10);
        return view('citas.citas', compact('citas'));
    }

    public function citaMore($cita)
    {
        $veterinarios = Veterinary::all();
        $cita = cita::find($cita);
        $tratamientos = tratamiento::where('id_cita', $cita->id)->get();
        return view('citas.citasmore', compact('cita', 'veterinarios', 'tratamientos'));
    }

    public function editCita($cita)
    {
        $cita = cita::find($cita);
        $veterinarios = Veterinary::all();

        return view('citas.editcita', compact('cita', 'veterinarios'));
    }

    public function updateCita(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_pet' => 'required',
            'id_veterinary' => 'required',
            'fecha' => 'required',
            'motivo' => 'required',
            'recipe_medico' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'hora_entrada' => 'required',
            'hora_salida' => 'required|after:hora_entrada',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Error de validación: ' . $validator->errors()->first());
        }

        $cita = cita::findOrFail($id);
        $cita->id_pet = $request->id_pet;
        $cita->id_veterinary = $request->id_veterinary;
        $cita->fecha = $request->fecha;
        $cita->hora_entrada = $request->hora_entrada;
        $cita->hora_salida = $request->hora_salida;
        $cita->motivo = $request->motivo;
        if ($request->hasFile('recipe_medico')) {
            $rutaArchivo = $request->file('recipe_medico')->store('recipes', 'public');
            $cita->recipe_medico = $rutaArchivo;
        }

        $cita->save();
        return redirect()->route('citas.citasmore', $cita->id)->with('success', 'Cita actualizada correctamente');
    }

    public function destroyCita($cita)
    {
        $cita = cita::find($cita);
        $cita->delete();
        return redirect()->route('citas');
    }
}
