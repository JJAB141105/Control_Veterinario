<?php

namespace App\Exports;

use App\Models\veterinary;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class VeterinaryExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return veterinary::select(
            'nombre',
            'apellido',
            'cedula',
            'telefono',
            'correo',
            'direccion',
            'colegiatura',
            'MPPS',
            'especialidad'
        )->get();
    }
    public function headings(): array
    {

        return [
            'nombre',
            'apellido',
            'cedula',
            'telefono',
            'correo',
            'direccion',
            'colegiatura',
            'MPPS',
            'especialidad',
        ];
    }
}
