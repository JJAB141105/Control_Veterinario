<?php

namespace App\Imports;

use App\Models\vacuna;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Para leer por nombre de columna
use Maatwebsite\Excel\Concerns\WithValidation; // Para validar datos
use App\Models\Species;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class VacunasImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $especie = Species::where('nombre', $row['categoria'])->first();
        if (!$especie) {
            return null;
        }
        return new vacuna([
            'nombre'    => $row['nombre'],
            'category_id'  => $especie->id,
            'dosis'     => $row['dosis'],
            'fecha'       => $row['fecha'],
        ]);
    }


    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'categoria' => 'required|exists:species,nombre',
            'dosis' => 'required|numeric|min:0|max:200',
            'fecha' => 'required|date',
        ];
    }
    public function customValidationMessages()
    {
        return [
            'categoria.required' => 'La categoría es obligatoria.',
            'categoria.exists' => 'La categoría escrita no existe en la base de datos (revisa ortografía).',
            'dosis.numeric' => 'La dosis debe ser un número.',
            'fecha.required' => 'La fecha es obligatoria.',
        ];
    }

    private function transformDate($value)
    {
        try {
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value);
            }
            return $value;
        } catch (\Exception $e) {
            return now();
        }
    }
}
