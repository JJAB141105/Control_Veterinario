<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\vacuna;
use App\Models\species;
use App\Imports\VacunasImport;
use App\Exports\VacunasExport;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel; // Importar Facade (perguntame que es eso) de Excel para usar la estupida exportacion
use Barryvdh\DomPDF\Facade\Pdf; // Importar Facade de PDF para usar la ridicula exportacion

class AdminVacunas extends Controller
{
    public function vacuna(Request $request)
    {
        $species = species::all();
        $query = vacuna::query();
        $vacuna = $query;
        return view('vacunas.vacuna', compact('vacuna', 'species'));
    }

    public function editVacuna($vacuna)
    {
        $species = species::all();
        $vacuna = vacuna::find($vacuna);
        return view('vacunas.editvacuna', compact('vacuna', 'species'));
    }
    public function updateVacuna(Request $request, $vacuna)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required',
            'category' => 'required',
            'dosis' => 'required|numeric',
            'fecha' => 'required|date',
        ]);
        if (!$vacuna || $validator->fails()) {
            return redirect()->route('error', 'Tal parece que hay errores en los datos ingresados');
        }
        $vacuna = vacuna::find($vacuna);
        $vacuna->nombre = $request->nombre;
        $vacuna->category_id = $request->category;
        $vacuna->dosis = $request->dosis;
        $vacuna->fecha = $request->fecha;
        $vacuna->save();
        return redirect()->route('vacuna')->with('success', 'Vacuna actualizada correctamente');
    }
    public function destroyVacuna($vacuna)
    {
        $vacuna = vacuna::find($vacuna);
        $vacuna->delete();
        return redirect()->route('vacuna');
    }
    public function exportarExcelVacunas()
    {
        //esto es pal eexcel papito
        return Excel::download(new VacunasExport, 'Reporte-Vacunas.xlsx');
    }
    public function exportarPdfVacunas()
    {
        //esta gafeda pal pdf
        $vacunas = vacuna::all();
        $species = species::all();
        $pdf = Pdf::loadView('PDF.PDFVacunas', compact('vacunas', 'species'));
        return $pdf->download('inventario-vacunas.pdf');
    }
}
