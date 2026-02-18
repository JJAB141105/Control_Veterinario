<?php

//Esto es para el momento en el que se crea un tratamiento, pasa del metodo post (que ahroa esta
// en un componente livewire) y lo observa para alterar la tabla de vacunas (mas especificamente el campo
//dosis)

namespace App\Observers;

use App\Models\vacuna;
use App\Models\Cita;
use App\Models\Tratamiento;

class TratamientoObserver
{

    //esta funcion es para cuando se crea un tratamiento, reste en 1 la cantidad total
    //de vacunas que hayan de ese tipo
    public function created(Tratamiento $tratamiento): void
    {
        if ($tratamiento->vacuna_id) {
            $vacuna = vacuna::find($tratamiento->vacuna_id);
            $vacuna->decrement('dosis');
        }
        $cita = Cita::find($tratamiento->id_cita);
        $cita->estado = 'Atendida';
        $cita->save();
    }

    // no me hagan hablar de la cantidad de IFs que hay... se que son mucho y que esta horrible
    //(horrible es poco la vv XDDDDDDDDDDD)

    //Los explico poco a poco
    public function updated(Tratamiento $tratamiento): void
    {

        //el if "Padre" comprueba si han habido cambios en el vacuna_id del tratamiento, si no los hay no ejecuta
        if ($tratamiento->isDirty('vacuna_id')) {

            //si el estado es "finalizado" solo se resta en 1 la dosis de la vacuna de ese tratamiento
            if ($tratamiento->estado == 'Finalizado') {
                $vacuna = vacuna::find($tratamiento->vacuna_id);
                $vacuna->decrement('dosis');
            } else {
                //En el controller de tratamientos puede llegar un NULL (lo acomode de esa manera) si la vacuna
                // es null entonces solo se suma 1 la vacuna anterior
                //(esto es cuando pasas de tener vacuna en el tratamiento, a no tenerla)
                if ($tratamiento->vacuna_id == NULL) {
                    $idOld = $tratamiento->getOriginal('vacuna_id');
                    $vacunaOld = vacuna::find($idOld);
                    $vacunaOld->increment('dosis');
                } else {
                    //si no es nulo el valor de vacuna entonces se comprueba si la vacuna que tenia antes
                    //de ser actualizada era null, si lo es, este if de aqui ejecuta y cambia la dosis de la
                    //vacuna anterior (esto es cuando pasas de no tener vacuna en el tratamiento, a tenerla)
                    if ($tratamiento->getOriginal('vacuna_id') == NULL) {
                        $idNew = $tratamiento->vacuna_id;
                        $vacunaNew = vacuna::find($idNew);
                        $vacunaNew->decrement('dosis');
                    }
                    //si habia una cauna antes entonces se cambia la cantidad de vacunas anterior y actual
                    //(esto es cuando psas de tener vacuna a cambiarla por otra)
                    else {
                        $idOld = $tratamiento->getOriginal('vacuna_id');
                        $vacunaOld = vacuna::find($idOld);
                        $vacunaOld->increment('dosis');
                        $idNew = $tratamiento->vacuna_id;
                        $vacunaNew = vacuna::find($idNew);
                        $vacunaNew->decrement('dosis');
                    }
                }
            }
        }
    }

    //el delt es el mas yzy, cuando eliminar un tratamiento este no restaura la cntidad de la vacuna
    public function deleted(Tratamiento $tratamiento): void
    {
        if ($tratamiento->estado == 'En proceso') {
            if ($tratamiento->vacuna_id) {
                $vacuna = vacuna::find($tratamiento->vacuna_id);
                $vacuna->increment('dosis');
            } else {
                $cita = Cita::find($tratamiento->id_cita);
                $cita->estado = 'Cancelada';
                $cita->save();
            }
        }
    }

    //estos 2 no se para que son, venian con el Observer cuando lo cree lol
    public function restored(vacuna $vacuna): void
    {
        //
    }
    public function forceDeleted(vacuna $vacuna): void
    {
        //
    }
}
