<?php

use App\Models\vacuna;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Database\Eloquent\Builder;
use App\Imports\VacunasImport;
use Maatwebsite\Excel\Facades\Excel;

new class extends Component {
    use WithPagination;
    use WithFileUploads;

    public $archivoExcel;
    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $dosisF = '';
    public $categoryF = '';

    // resetea los buscadores de lo filtroas //
    public function updatedSearch()
    {
        $this->resetPage();
    }
    public function updatedDosisF()
    {
        $this->resetPage();
    }
    public function updatedCategoryF()
    {
        $this->resetPage();
    }

    #[On('vacuna-creada')]
    public function refreshTable()
    {
        $this->resetPage();
    }
    public function with()
    {
        $vacunas = Vacuna::with('category')
            ->when($this->search, function (Builder $query) {
                $query->where('nombre', 'like', '%' . $this->search . '%');
            })
            ->when($this->dosisF, function (Builder $query) {
                $query->where('dosis', 'like', '%' . $this->dosisF . '%');
            })
            ->when($this->categoryF, function (Builder $query) {
                $query->where('category_id', $this->categoryF);
            })
            ->latest()
            ->paginate(3);
        $vacunas->onEachSide(0);
        return [
            'vacuna' => $vacunas,
        ];
    }
    public function importar()
    {
        $this->validate([
            'archivoExcel' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);
        try {
            Excel::import(new VacunasImport(), $this->archivoExcel);
            $this->dispatch('swal:modal', [
                'type' => 'success',
                'title' => 'Importación Exitosa',
                'text' => 'Las vacunas se han cargado correctamente.',
            ]);
            $this->reset('archivoExcel');
        } catch (\Exception $e) {
            $this->dispatch('swal:modal', [
                'type' => 'error',
                'title' => 'Error',
                'text' => 'Hubo un error al leer el archivo: ' . $e->getMessage(),
            ]);
        }
    }
    public function limpiarFiltros()
    {
        $this->reset(['search', 'dosisF', 'categoryF']);
        $this->resetPage();
    }
};
?>
<div
    class="border-4 border-violet-100 hover:border-violet-300 transition ease-in-out duration-300 shadow-xl shadow-violet-100 rounded-xl p-3 h-full w-full md:w-2/3 overflow-x-auto">
    @include('partials.Vacuna.VacunaFilter')
    @if ($vacuna->isEmpty())
        <x-mensaje-defoult type="violet">
            Vacunas
        </x-mensaje-defoult>
    @else
        <div class="mt-4 overflow-x-auto rounded-xl border-3 border-violet-300 shadow-sm shadow-violet-100">
            <table class="w-full text-center">
                <thead class="bg-violet-900 text-white">
                    <tr>
                        <th class="py-3 px-4">Nombre</th>
                        <th class="py-3 px-4 hidden md:table-cell">Categoria</th>
                        <th class="py-3 px-4">Dosis</th>
                        <th class="py-3 px-4 hidden md:table-cell">Fecha</th>
                        <th class="py-3 px-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-violet-100">
                    @foreach ($vacuna as $item)
                        <tr class="hover:bg-violet-50 transition-colors bg-white">
                            <td class="py-3 px-4 text-gray-700 font-medium">
                                {{ $item->nombre }}
                                <div class="md:hidden text-xs text-gray-400 mt-1">
                                    {{ $item->category->nombre }} | {{ $item->fecha }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-gray-700 hidden md:table-cell">
                                {{ $item->category->nombre }}
                            </td>
                            <td class="py-3 px-4 text-gray-700">
                                @if ($item->dosis == 0)
                                    <span class="text-red-500 font-bold text-sm">Agotado</span>
                                @else
                                    {{ $item->dosis }}
                                @endif
                            </td>
                            <td class="py-3 px-4 hidden md:table-cell">
                                @php
                                    $fecha = \Carbon\Carbon::parse($item->fecha);
                                    $vencida = $fecha->isPast();
                                @endphp

                                <div @class([
                                    'inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-medium border shadow-sm',
                                    'bg-red-50 text-red-700 border-red-200' => $vencida,
                                    'bg-emerald-50 text-emerald-700 border-emerald-200' => !$vencida,
                                ])>
                                    @if ($vencida)
                                        <i class="fa-solid fa-triangle-exclamation"></i> Vencida
                                    @else
                                        <i class="fa-regular fa-clock"></i> Vence:
                                    @endif

                                    <span class="font-bold">
                                        {{ $fecha->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <x-btn-edti-delt :edit-route="route('editVacuna', $item->id)" :delete-route="route('destroyVacuna', $item->id)" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="flex flex-col lg:flex-row gap-4 mt-4 items-start lg:items-center justify-between w-full">
            <div class="flex gap-2 shrink-0 w-full lg:w-auto">
                <x-btn-simple href="{{ route('exportarExcelVacunas') }}" type="violet"
                    class="w-1/2 lg:w-auto justify-center">
                    Excel
                </x-btn-simple>
                <x-btn-simple href="{{ route('exportarPdfVacunas') }}" type="indigo"
                    class="w-1/2 lg:w-auto justify-center">
                    PDF
                </x-btn-simple>
            </div>

            <div class="w-full lg:w-auto grow bg-white border border-gray-200 rounded-xl shadow-sm p-1.5">

                <form wire:submit.prevent="importar" class="flex flex-col md:flex-row gap-2 items-center">

                    <span
                        class="text-xs font-bold text-gray-500 uppercase tracking-wide px-2 hidden md:block whitespace-nowrap">
                        Importar:
                    </span>

                    <div class="w-full relative h-[42px] group">

                        <input type="file" wire:model="archivoExcel"
                            class="absolute inset-0 w-full h-full opacity-0 z-20 cursor-pointer" />

                        <div
                            class="absolute inset-0 w-full h-full bg-gray-50/50 border border-gray-200 rounded-lg flex items-center px-2 transition-all duration-300 group-hover:bg-violet-50 group-hover:border-violet-300">

                            <span
                                class="bg-violet-100 text-violet-700 text-xs font-bold px-4 py-1.5 rounded-full mr-3 shrink-0 group-hover:bg-violet-200 transition-colors">
                                Seleccionar
                            </span>
                            <span class="text-sm text-slate-500 truncate select-none">
                                @if ($archivoExcel)
                                    {{ method_exists($archivoExcel, 'getClientOriginalName') ? $archivoExcel->getClientOriginalName() : 'Archivo cargado' }}
                                @else
                                    Archivo Excel
                                @endif
                            </span>
                        </div>
                        @error('archivoExcel')
                            <span
                                class="text-red-500 text-[10px] font-medium absolute -bottom-4 left-1 z-30">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full md:w-auto bg-violet-600 hover:bg-violet-700 text-white font-medium py-2 px-6 rounded-lg transition-all shadow-md shadow-violet-200 whitespace-nowrap disabled:opacity-50 disabled:cursor-not-allowed h-[42px] flex items-center justify-center shrink-0">
                        <span wire:loading.remove wire:target="importar">Subir</span>
                        <span wire:loading wire:target="importar" class="text-xs"> Cargando</span>
                    </button>
                </form>
            </div>
        </div>
        <div class="mt-4">
            {{ $vacuna->links('pagination::pagination') }}
        </div>
    @endif

</div>
