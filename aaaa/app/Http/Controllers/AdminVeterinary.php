<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Veterinary;
use App\Models\Owner;
use App\Models\Cita;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VeterinaryExport;
use App\Models\Tuition;
use App\Models\Specialty;
use Illuminate\Support\Facades\Validator;
use App\Mail\BienvenidaVeterinary;
use Illuminate\Support\Facades\Mail;

class AdminVeterinary extends Controller
{

    public function editVeterinary($veterinary)
    {
        $veterinary = Veterinary::find($veterinary);
        $tuitions = Tuition::all();
        $specialties = Specialty::all();
        return view('usuarios.Vet.editveterinary', compact('veterinary', 'tuitions', 'specialties'));
    }
    public function moreVeterinary($veterinary)
    {
        $veterinary = Veterinary::find($veterinary);
        $citas = Cita::where('id_veterinary', $veterinary->id)->get();
        return view('usuarios.Vet.VetMore', compact('veterinary', 'citas'));
    }
    public function updateVeterinary(Request $request, $veterinary)
    {
        $veterinary = Veterinary::find($veterinary);
        $vetExists = Veterinary::where('id', '!=', $veterinary->id)
            ->where(function ($query) use ($request) {
                $query->where('cedula', $request->cedula)
                    ->orWhere('correo', $request->correo)
                    ->orWhere('MPPS', $request->MPPS);
            })->first();

        $ownerExists = Owner::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();

        if ($veterinary->isDirty()) {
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
                return redirect()->route('error')->with('error', 'Los datos del veterinario no son validos');
            }
        }

        if ($vetExists || $ownerExists) {
            return redirect()->route('error')->with('error', 'El veterinario ya se encuentra registrado con esos datos');
        }
        $veterinary->nombre = $request->nombre;
        $veterinary->apellido = $request->apellido;
        $veterinary->cedula = $request->cedula;
        $veterinary->telefono = $request->telefono;
        $veterinary->correo = $request->correo;
        $veterinary->direccion = $request->direccion;
        $veterinary->id_tuition = $request->id_tuition;
        $veterinary->MPPS = $request->MPPS;
        $veterinary->especialidad_id = $request->especialidad_id;
        $veterinary->save();
        return redirect()->route('user')->with('success', 'Veterinario actualizado correctamente');
    }
    public function deleteVeterinary($veterinary)
    {
        $veterinary = Veterinary::find($veterinary);
        $veterinary->delete();
        return redirect()->route('user');
    }
    public function createVeterinary(Request $request)
    {
        $veterinary = new Veterinary();
        $vetExists = Veterinary::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->orWhere('MPPS', $request->MPPS)
            ->first();

        $ownerExists = Owner::where('cedula', $request->cedula)
            ->orWhere('correo', $request->correo)
            ->first();

        if ($vetExists || $ownerExists) {
            return redirect()->route('error')->with('error', 'El usuario o veterinario ya se encuentra registrado con esos datos');
        }
        $veterinary->nombre = $request->nombre;
        $veterinary->apellido = $request->apellido;
        $veterinary->cedula = $request->cedula;
        $veterinary->telefono = $request->telefono;
        $veterinary->correo = $request->correo;
        $veterinary->direccion = $request->direccion;
        $veterinary->password = $request->password;
        $veterinary->id_tuition = $request->id_tuition;
        $veterinary->MPPS = $request->MPPS;
        $veterinary->especialidad_id = $request->especialidad_id;
        $veterinary->save();
        Mail::to($veterinary->correo)->send(new BienvenidaVeterinary($veterinary, $request->password));
        return redirect()->route('user')->with('success', 'Veterinario creado correctamente');
    }
    public function exportarExcelVeterinary()
    {
        return Excel::download(new VeterinaryExport, 'veterinary.xlsx');
    }
    public function exportarPdfVeterinary()
    {
        $veterinary = Veterinary::all();
        $pdf = Pdf::loadView('PDF.PDFVeterinary', compact('veterinary'));
        return $pdf->download('personal-veterinary.pdf');
    }
}
