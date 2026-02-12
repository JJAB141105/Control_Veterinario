<?php

use Livewire\Component;
use App\Models\vacuna;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $dosisF = '';
    public $categoryF = '';

    public function updatedSearch() { $this->resetPage(); }
    public function updatedDosisF() { $this->resetPage(); }
    public function updatedCategoryF() { $this->resetPage(); }

    public function with()
    {
        $vacunas = vacuna::with('category')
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
            ->paginate(6); // 

        return [
            'vacuna' => $vacunas,
        ];
    }

    public function limpiarFiltros()
    {
        $this->reset(['search', 'dosisF', 'categoryF']);
        $this->resetPage();
    }
};
?>

<div class="border-4 border-violet-100 hover:border-violet-300 transition ease-in-out duration-300 shadow-xl shadow-violet-100 rounded-xl p-1 h-full w-full overflow-x-auto resize-none">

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
                        <th class="py-3 px-4">Estado</th> 
                    </tr>
                </thead>
                <tbody class="divide-y divide-violet-100">
                    @foreach ($vacuna as $item)
                        <tr class="hover:bg-violet-50 transition-colors bg-white">

                            <td class="py-3 px-4 text-gray-700 font-medium">
                                {{ $item->nombre }}
                                <div class="md:hidden text-xs text-gray-400 mt-1">
                                    {{ $item->category->nombre ?? 'Sin categoría' }} | {{ $item->fecha }}
                                </div>
                            </td>

                            <td class="py-3 px-4 text-gray-700 hidden md:table-cell">
                                {{ $item->category->nombre ?? 'N/A' }}
                            </td>

                            <td class="py-3 px-4 text-gray-700">
                                @if ($item->dosis == 0)
                                    <span class="text-red-500 font-bold text-sm">Agotado</span>
                                @else
                                    <span class="bg-violet-100 text-violet-700 px-2 py-1 rounded-md font-mono font-bold">
                                        {{ $item->dosis }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-gray-700 hidden md:table-cell">
                                {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                            </td>

                            <td class="py-3 px-4">
                            
                                @if ($item->dosis > 0)
                                    <span class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">
                                        Disponible
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">
                                        No disponible
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $vacuna->links('pagination::pagination') }}
        </div>
    @endif
</div>