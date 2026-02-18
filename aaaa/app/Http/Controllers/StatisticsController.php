<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cita;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function statistics(Request $request)
    {
        $selectedYear = $request->query('year', Carbon::now()->year);

        $startYear = cita::min('fecha') ? Carbon::parse(cita::min('fecha'))->year : Carbon::now()->subYears(5)->year;
        $endYear = cita::max('fecha') ? Carbon::parse(cita::max('fecha'))->year : Carbon::now()->year;

        $years = range($startYear, $endYear);

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[] = Carbon::createFromDate($selectedYear, $m, 1)->format('Y-m');
        }

        $results = cita::select(
            DB::raw('DATE_FORMAT(fecha, "%Y-%m") as month'),
            'estado',
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('fecha', $selectedYear)
            ->groupBy('month', 'estado')
            ->orderBy('month')
            ->get();

        $dataMap = [];
        foreach ($results as $row) {
            $dataMap[$row->month][$row->estado] = $row->total;
        }

        $estados = ['Cancelada', 'Pendiente', 'Atendida'];
        $datasets = [];
        foreach ($estados as $estado) {
            $values = [];
            foreach ($months as $month) {
                $values[] = $dataMap[$month][$estado] ?? 0;
            }
            $datasets[] = [
                'label' => ucfirst($estado),
                'data' => $values,
                'backgroundColor' => match ($estado) {
                    'Cancelada' => 'rgba(255, 99, 132, 0.6)',
                    'Pendiente' => 'rgba(255, 159, 64, 0.6)',
                    'Atendida' => 'rgba(75, 192, 192, 0.6)',
                },
                'borderColor' => match ($estado) {
                    'Cancelada' => 'rgba(255, 99, 132, 1)',
                    'Pendiente' => 'rgba(255, 159, 64, 1)',
                    'Atendida' => 'rgba(75, 192, 192, 1)',
                },
                'borderWidth' => 1
            ];
        }

        // Dataset para total
        $totalValues = [];
        foreach ($months as $month) {
            $total = array_sum($dataMap[$month] ?? []);
            $totalValues[] = $total;
        }
        $datasets[] = [
            'label' => 'Total',
            'data' => $totalValues,
            'backgroundColor' => 'rgba(54, 162, 235, 0.6)',
            'borderColor' => 'rgba(54, 162, 235, 1)',
            'borderWidth' => 1
        ];

        $labels = $months;

        return view('estadisticas.estadisticas', compact('labels', 'datasets', 'years', 'selectedYear'));
    }

    public function species(Request $request)
    {
        $month = $request->query('month');

        if (empty($month)) {
            return response()->json(['labels' => [], 'data' => []]);
        }

        try {
            $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        } catch (\Exception $e) {
            return response()->json(['labels' => [], 'data' => []]);
        }

        $end = $start->copy()->endOfMonth();

        $results = cita::whereBetween('fecha', [$start->toDateString(), $end->toDateString()])
            ->join('pets', 'citas.id_pet', '=', 'pets.id')
            ->join('species', 'pets.especie_id', '=', 'species.id')
            ->select('species.nombre as especie', DB::raw('count(*) as total'))
            ->groupBy('species.nombre')
            ->orderBy('total', 'desc')
            ->get();

        $labels = $results->pluck('especie')->toArray();
        $data = $results->pluck('total')->toArray();

        return response()->json(['labels' => $labels, 'data' => $data]);
    }
}
