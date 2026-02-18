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
        return veterinary::join('tuitions', 'veterinary.id_tuition', '=', 'tuitions.id')
            ->select(
                'veterinary.nombre',
                'veterinary.apellido',
                'veterinary.cedula',
                'veterinary.telefono',
                'veterinary.correo',
                'veterinary.direccion',
                'tuitions.name as colegio',
                'veterinary.MPPS',
                'veterinary.especialidad'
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
            'colegio',
            'MPPS',
            'especialidad',
        ];
    }
}
