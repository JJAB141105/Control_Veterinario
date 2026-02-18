<?php

namespace App\Exports;

use App\Models\vacuna;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // Para poner títulos a las columnas
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Para que las celdas se ajusten al texto

class VacunasExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        //aqui se especifica que columnas se van a exportar en el mugroso excel
        return vacuna::query()->join('species', 'vacuna.category_id', '=', 'species.id')->select(
            'vacuna.nombre',
            'species.nombre as categoria',
            'vacuna.dosis',
            'vacuna.fecha'
        )->get();
    }
    public function headings(): array
    {
        //aqui se especifica el nombre de las columnas en el mugroso excel
        return [
            'nombre',
            'categoria',
            'dosis',
            'fecha',
        ];
    }
}
