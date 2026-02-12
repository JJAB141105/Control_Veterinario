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

    public function updateCita(Request $request, $cita)
    {
        $validator = Validator::make($request->all(), [
            'id_pet' => 'required',
            'id_veterinary' => 'required',
            'fecha' => 'required',
            'hora_entrada' => 'required',
            'hora_salida' => 'required',
            'motivo' => 'required',
            'estado' => 'required',
            'recipe_medico' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->route('error')->with('error', 'Tal parece que hay errores en los datos ingresados');
        }
        $cita = cita::find($cita);
        $cita->id_pet = $request->id_pet;
        $cita->id_veterinary = $request->id_veterinary;
        $cita->fecha = $request->fecha;
        $cita->hora_entrada = $request->hora_entrada;
        $cita->hora_salida = $request->hora_salida;
        $cita->motivo = $request->motivo;
        $cita->estado = $request->estado;
        if ($cita->estado != $request->estado) {
            $cita->estado = $request->estado;
            Mail::to($cita->pet->owner->correo)->send(new editCita($cita));
        } else {
            $cita->estado = $request->estado;
        }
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
