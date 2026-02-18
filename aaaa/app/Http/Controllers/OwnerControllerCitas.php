<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\veterinary;
use App\Models\pet;
use App\Models\cita;
use App\Models\Owner;
use App\Models\tratamiento;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class OwnerControllerCitas extends Controller
{
    public function citasOwner()
    {
        $owner = Auth::guard('owner')->user()->id;
        $mascotas = pet::where('owner_id', '=', $owner)->get();
        $citas = cita::where('id_owner', $owner)->paginate(6);
        $veterinarios = veterinary::all();
        return view('owner.Citas.citas', compact('veterinarios', 'mascotas', 'citas'));
    }
    public function editCitaOwner($cita)
    {
        $mascotas = pet::all();
        $cita = cita::find($cita);
        $veterinarios = Veterinary::all();

        return view('owner.Citas.editcitaOwner', compact('cita', 'veterinarios', 'mascotas'));
    }
    public function updateCitaOwner(Request $request, $id)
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
        return redirect()->route('citasOwner')->with('success', 'Cita actualizada correctamente');
    }
    public function CitaMoreOwner($cita)
    {
        $cita = Cita::with(['pet', 'veterinary', 'owner'])->findOrFail($cita);
        return view('owner.Citas.CitasMore', compact('cita'));
    }
    public function downloadCitaPdf($id)
    {
        $owner = Owner::find(Auth::guard('owner')->user()->id);
        $cita = Cita::with(['pet', 'veterinary', 'owner'])->findOrFail($id);
        $pdf = Pdf::loadView('PDF.PDFCitaOwner', compact('cita', 'owner'));

        return $pdf->download('Comprobante-Cita-' . $owner->nombre . '-' . $owner->apellido . '-' . $owner->cedula . '.pdf');
    }
    public function downloadTratamientoPdf($id)
    {
        $tratamiento = Tratamiento::with([
            'cita.owner',
            'cita.pet',
            'cita.veterinary'
        ])->findOrFail($id);
        $owner = $tratamiento->cita->owner;
        $pdf = Pdf::loadView('PDF.PDFTratamientoOwner', compact('tratamiento', 'owner'));

        return $pdf->download('Comprobante-Tratamiento-' . $owner->nombre . '-' . $owner->apellido . '-' . $owner->cedula . '.pdf');
    }
}
