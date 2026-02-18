<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cita;
use App\Models\Tratamiento;
use App\Models\vacuna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VeterinaryController extends Controller
{
    public function index()
    {

        $vetId = auth()->guard('veterinary')->user()->id;


        $citaCount = Cita::where('id_veterinary', $vetId)->count();
        $vacunaCount = Vacuna::count();
        $tratamientoCount = Tratamiento::whereHas('cita', function ($query) use ($vetId) {
            $query->where('id_veterinary', $vetId);
        })->count();


        $citasRecientes = Cita::with(['owner', 'pet'])
            ->where('id_veterinary', $vetId)
            ->latest()
            ->take(4)
            ->get();


        $endMonth = Carbon::now()->endOfMonth();
        $startMonth = Carbon::now()->subMonths(2)->startOfMonth();

        $counts = Tratamiento::whereHas('cita', function ($query) use ($vetId) {
            $query->where('id_veterinary', $vetId);
        })
            ->whereBetween('fecha_inicio', [$startMonth->toDateString(), $endMonth->toDateString()])
            ->whereNotNull('vacuna_id')
            ->select('vacuna_id', DB::raw('count(*) as total'))
            ->groupBy('vacuna_id')
            ->pluck('total', 'vacuna_id')
            ->toArray();


        $labels = [];
        $data = [];
        $bgColors = [];
        $borderColors = [];


        $vacunasUsadas = Vacuna::whereIn('id', array_keys($counts))->get();

        foreach ($vacunasUsadas as $i => $vac) {
            $labels[] = $vac->nombre;
            $data[] = $counts[$vac->id];


            $h = ($i * 45) % 360;
            $bgColors[] = "hsla({$h}, 70%, 50%, 0.6)";
            $borderColors[] = "hsla({$h}, 70%, 35%, 1)";
        }

        $datasets = [
            [
                'label' => 'Mis Aplicaciones (3 meses)',
                'data' => $data,
                'backgroundColor' => $bgColors,
                'borderColor' => $borderColors,
                'borderWidth' => 1
            ]
        ];

        return view('veterinary.index', compact(
            'citaCount',
            'vacunaCount',
            'tratamientoCount',
            'citasRecientes',
            'labels',
            'datasets'
        ));
    }

    public function error()
    {
        return view('veterinary.error');
    }

    public function citas()
    {
        $vetId = Auth::guard('veterinary')->user()->id;

        $citas = cita::where('id_veterinary', $vetId)
            ->where('estado', 'Pendiente')
            ->with(['pet', 'owner'])
            ->orderBy('fecha', 'asc')
            ->orderBy('hora_entrada', 'asc')
            ->paginate(10);

        return view('veterinary.pacientes', compact('citas'));
    }

    public function tratamientos()
    {
        $vetId = auth()->guard('veterinary')->id();

        $citas = \App\Models\cita::where('id_veterinary', $vetId)
            ->where('estado', 'Pendiente')
            ->with(['pet', 'owner'])
            ->get();

        $vacunas = \App\Models\vacuna::with('category')->where('dosis', '>', 0)->get();

        return view('veterinary.HistorialTratamientos', compact('citas', 'vacunas'));
    }

    public function atenderCita($id)
    {

        $citaSeleccionada = \App\Models\cita::with(['pet.especie', 'owner'])->findOrFail($id);

        $vacunas = \App\Models\vacuna::where('dosis', '>', 0)->get();

        return view('veterinary.VetTratamiento', compact('citaSeleccionada', 'vacunas'));
    }

    public function guardarTratamiento(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'id_cita' => 'required',
            'enfermedad' => 'required',
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'estado' => 'required',
            'vacuna_id' => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->route('veterinary.error')->with('error', 'Faltan campos obligatorios. Por favor verifique el formulario.');
        }

        $nuevo = new \App\Models\Tratamiento();
        $nuevo->id_cita = $request->id_cita;
        $nuevo->enfermedad = $request->enfermedad;
        $nuevo->vacuna_id = $request->vacuna_id;
        $nuevo->descripcion = $request->descripcion;
        $nuevo->fecha_inicio = $request->fecha_inicio;
        $nuevo->fecha_fin = $request->fecha_fin;


        $estadoEntrante = $request->estado ?? 'En proceso';
        $nuevo->estado = ($estadoEntrante === 'Recuperado') ? 'Finalizado' : $estadoEntrante;


        $nuevo->save();


        $cita = \App\Models\cita::find($request->id_cita);
        if ($cita) {
            $cita->estado = 'Atendida';
            $cita->save();
        }

        if ($request->filled('vacuna_id')) {
            $vacuna = \App\Models\vacuna::find($request->vacuna_id);
            if ($vacuna && $vacuna->dosis > 0) {
                $vacuna->decrement('dosis');
            }
        }

        return redirect()->route('veterinary.tratamientos')
            ->with('success', '¡Tratamiento registrado y stock de vacuna actualizado!');
    }

    public function editTratamiento($id)
    {
        $vetId = auth()->guard('veterinary')->id();


        $tratamiento = \App\Models\Tratamiento::where('id', $id)
            ->whereHas('cita', function ($q) use ($vetId) {
                $q->where('id_veterinary', $vetId);
            })->first();


        if (!$tratamiento) {
            $tratamiento = \App\Models\Tratamiento::where('id_cita', $id)
                ->whereHas('cita', function ($q) use ($vetId) {
                    $q->where('id_veterinary', $vetId);
                })->first();
        }


        if (!$tratamiento) {

            $citaExiste = \App\Models\cita::where('id', $id)->where('id_veterinary', $vetId)->exists();
            if ($citaExiste) {
                return redirect()->route('veterinary.atender', $id)
                    ->with('info', 'Esta cita aún no tiene un tratamiento registrado. Por favor, créalo aquí.');
            }
            abort(404);
        }

        $vacunas = \App\Models\vacuna::where('dosis', '>', 0)->get();
        return view('veterinary.tratamientos_edit', compact('tratamiento', 'vacunas'));
    }
    public function vacunas()
    {
        $vacunas = \App\Models\vacuna::paginate(10);

        return view('veterinary.VetVacunas', compact('vacunas'));
    }

    public function updateTratamiento(Request $request, $id)
    {
        $tratamiento = \App\Models\Tratamiento::whereHas('cita', function ($q) {
            $q->where('id_veterinary', auth()->guard('veterinary')->id());
        })->findOrFail($id);

        $datos = $request->all();

        if (isset($datos['estado']) && $datos['estado'] === 'Recuperado') {
            $datos['estado'] = 'Finalizado';
        }

        $tratamiento->update($datos);

        return redirect()->route('veterinary.tratamientos')->with('success', 'Tratamiento actualizado correctamente.');
    }

    public function viewTratamientos()
    {

        $citas = cita::where('id_veterinary', Auth::guard('veterinary')->id())
            ->where('estado', '!=', 'Cancelada')
            ->with(['pet', 'owner'])
            ->get();

        $vacunas = vacuna::where('dosis', '>', 0)->get();

        return view('veterinary.VetTratamiento', compact('citas', 'vacunas'));
    }

    public function showTratamiento($id)
    {
        $vetId = auth()->guard('veterinary')->id();


        $tratamiento = \App\Models\Tratamiento::where('id', $id)
            ->whereHas('cita', function ($q) use ($vetId) {
                $q->where('id_veterinary', $vetId);
            })->first();

        if (!$tratamiento) {
            $tratamiento = \App\Models\Tratamiento::where('id_cita', $id)
                ->whereHas('cita', function ($q) use ($vetId) {
                    $q->where('id_veterinary', $vetId);
                })->first();
        }


        if (!$tratamiento) {
            return redirect()->route('veterinary.home')
                ->with('error', 'Aún no existe un historial para esta cita.');
        }

        return view('veterinary.tratamientos_show', compact('tratamiento'));
    }

    public function config()
    {
        return view('configuraciones.veterinaryconfig');
    }

    public function updateConfig(Request $request)
    {
        /** @var \App\Models\Veterinary $user */
        $user = Auth::guard('veterinary')->user();


        if (!$user) {
            return back()->with('error', 'Sesión no válida.');
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required',
            'correo' => 'required|email|unique:veterinary,correo,' . $user->id,
            'direccion' => 'required',
        ]);


        $user->fill($request->only(['nombre', 'apellido', 'telefono', 'correo', 'direccion']));
        $user->save();

        return back()->with('success', '¡Perfil actualizado con éxito!');
    }
}
