<?php

namespace App\Imports;

use App\Models\vacuna;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Para leer por nombre de columna
use Maatwebsite\Excel\Concerns\WithValidation; // Para validar datos

class VacunasImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // aqui se revisa que los datos sean correctos
        return new vacuna([
            'nombre'    => $row['nombre'],
            'category'  => $row['category'],
            'dosis'     => $row['dosis'],
            'fecha'     => $row['fecha'],
        ]);
    }

    // aqui se determinana las "reglas" de validacion para los datos del mugroso excel
    public function rules(): array
    {
        return [
            'nombre' => 'required',
            'category' => 'required',
            'dosis' => 'required',
            'fecha' => 'required',
        ];
    }
}
