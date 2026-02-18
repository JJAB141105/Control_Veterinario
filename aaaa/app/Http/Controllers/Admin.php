<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\vacuna;
use App\Models\cita;
use App\Models\Owner;
use App\Models\pet;
use App\Models\veterinary;
use App\Models\species;
use App\Models\Tratamiento;
use App\Models\Tuition;
use App\Models\Specialty;


class Admin extends Controller
{
    public function logout()
    {
        return view('admin.logout');
    }
    public function adminconfig()
    {
        $species = species::all();
        return view('configuraciones.adminconfig', compact('species'));
    }
    public function index(Request $request)
    {

        $owner = Owner::all();
        $veterinary = Veterinary::all();

        $totalUsersList = $owner->concat($veterinary)->sortByDesc('created_at');
        $totalUserCount = $totalUsersList->count();

        $cita = cita::all();
        $citaCount = cita::count();

        $vacuna = vacuna::all();
        $vacunaCount = vacuna::count();
        $pet = pet::all();
        $tratamiento = Tratamiento::all();
        $tratamientoCount = Tratamiento::count();

        //Estadisticas de tratamientos (ultimos 3 meses)
        $endMonth = Carbon::now()->endOfMonth();
        $startMonth = Carbon::now()->subMonths(2)->startOfMonth();

        // Todas las vacunas
        $vacunas = vacuna::orderBy('nombre')->get();

        // Conteo de usos en tratamientos en el periodo, por vacuna_id
        $counts = Tratamiento::whereBetween('fecha_inicio', [$startMonth->toDateString(), $endMonth->toDateString()])
            ->whereNotNull('vacuna_id')
            ->select('vacuna_id', DB::raw('count(*) as total'))
            ->groupBy('vacuna_id')
            ->pluck('total', 'vacuna_id')
            ->toArray();

        $labels = [];
        $data = [];
        foreach ($vacunas as $i => $vac) {
            $labels[] = $vac->nombre;
            $data[] = isset($counts[$vac->id]) ? (int) $counts[$vac->id] : 0;
        }

        // Generar colores dinámicos por índice (HSLA)
        $bgColors = [];
        $borderColors = [];
        foreach ($vacunas as $i => $vac) {
            $h = ($i * 37) % 360;
            $bgColors[] = "hsla({$h},70%,50%,0.6)";
            $borderColors[] = "hsla({$h},70%,35%,1)";
        }

        $datasets = [
            [
                'label' => '(últimos 3 meses)',
                'data' => $data,
                'backgroundColor' => $bgColors,
                'borderColor' => $borderColors,
                'borderWidth' => 1
            ]
        ];

        return view('admin.index', compact('vacuna', 'cita', 'citaCount', 'owner', 'pet', 'totalUsersList', 'totalUserCount', 'vacunaCount', 'tratamiento', 'tratamientoCount', 'labels', 'datasets'));
    }
    public function acount()
    {
        return view('usuarios.acount');
    }

    public function error()
    {
        return view('usuarios.error');
    }
    public function estadisticas()
    {
        return view('estadisticas.estadisticas');
    }
    public function user(Request $request)
    {

        $queryOwner = Owner::query();
        $queryVet = Veterinary::query();

        $veterinary = $queryVet->latest()->get();
        $owner = $queryOwner->latest()->get();
        $tuitions = Tuition::all();
        $specialties = Specialty::all();
        return view('usuarios.user', compact('owner', 'veterinary', 'tuitions', 'specialties'));
    }
}
