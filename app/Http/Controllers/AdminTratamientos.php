<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tratamiento;
use App\Models\cita;
use App\Models\vacuna;
use App\Mail\alertaTratamiento;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AdminTratamientos extends Controller
{
    public function index()
    {
        $vacunas = vacuna::all();
        $tratamientos = Tratamiento::with(['cita.pet', 'cita.owner'])->latest()->paginate(10);
        $citas = cita::with(['pet', 'owner'])->get();
        return view('tratamiento.Tratamientos', compact('tratamientos', 'citas', 'vacunas'));
    }
    public function more($id)
    {
        $vacunas = vacuna::all();
        $tratamiento = Tratamiento::findOrFail($id);
        $citas = cita::with(['pet', 'owner'])->get();
        return view('tratamiento.TratamientoMore', compact('tratamiento', 'vacunas', 'citas'));
    }

    public function create()
    {
        $vacunas = vacuna::all();
        $citas = cita::with(['pet', 'owner'])->get();
        return view('admin.tratamientos.create', compact('citas', 'vacunas'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_cita' => 'required|exists:citas,id',
            'enfermedad' => 'required|string',
            'vacuna_id' => 'nullable|exists:vacuna,id',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|in:En proceso,Finalizado',
        ]);

        
        if ($validator->fails()) {
            return redirect()->route('error')->with('error', 'Tal parece que hay errores en los datos ingresados');
        }

        $tratamiento = Tratamiento::create($request->all());
        
        Mail::to($tratamiento->cita->owner->correo)->send(new alertaTratamiento($tratamiento));
        return redirect()->back()->with('success', 'Tratamiento creado correctamente');
    }

    public function edit($id)
    {
        $tratamiento = Tratamiento::findOrFail($id);
        $vacunas = vacuna::all();
        $citas = cita::with('pet', 'owner')->get();
        return view('tratamiento.EditTratamiento', compact('tratamiento', 'citas', 'vacunas'));
    }

    public function update(Request $request, $id)
    {
        $tratamiento = Tratamiento::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'enfermedad' => 'required',
            'vacuna_id' => 'nullable',
            'descripcion' => 'required',
            'estado' => 'required',
        ]);
        if (!$tratamiento || $validator->fails()) {
            return redirect()->route('error', 'Tal parece que hay errores en los datos ingresados');
        }

        $datos = $request->all();

        if ($request->vacuna_id == 'NULL') {
            $datos['vacuna_id'] = null;
        }

        $tratamiento->update($datos);

        return redirect()->route('admin.tratamientos')->with('success', 'Tratamiento actualizado correctamente');
    }
    public function destroy($id)
    {
        try {
            $tratamiento = Tratamiento::findOrFail($id);
            $tratamiento->delete();

            return redirect()->route('admin.tratamientos')->with('success', 'Tratamiento eliminado correctamente');
        } catch (\Exception $e) {
            return redirect()->route('error', 'Tal parece que hay errores en los datos ingresados');
        }
    }
}
