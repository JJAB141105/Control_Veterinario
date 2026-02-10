<?php

namespace App\Http\Controllers;

use App\Models\tratamiento;
use Illuminate\Http\Request;
use App\Models\cita;
use App\Models\Veterinary;
use App\Models\pet;
use Illuminate\Support\Facades\Auth;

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

    public function updateCita(Request $request, $cita)
    {
        $cita = cita::find($cita);
        $cita->id_pet = $request->id_pet;
        $cita->id_veterinary = $request->id_veterinary;
        $cita->fecha = $request->fecha;
        $cita->hora_entrada = $request->hora_entrada;
        $cita->hora_salida = $request->hora_salida;
        $cita->motivo = $request->motivo;
        $cita->estado = $request->estado;
        if ($request->hasFile('recipe_medico')) {
            $archivo = $request->file('recipe_medico');
            $nombreOriginal = $archivo->getClientOriginalName();
            $nombreUnico = time() . '_' . $nombreOriginal;
            $rutaArchivo = $archivo->storeAs('recipes', $nombreUnico, 'public');
            $cita->recipe_medico = $rutaArchivo;
        }
        $cita->save();
        return redirect()->route('citas');
    }

    public function destroyCita($cita)
    {
        $cita = cita::find($cita);
        $cita->delete();
        return redirect()->route('citas');
    }
}
