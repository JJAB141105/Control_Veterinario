<?php

use App\Models\Vacuna;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $dosisF = '';
    public $categoryF = '';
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
            ->paginate(5);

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

                            <td class="py-3 px-4 text-gray-700 hidden md:table-cell">
                                {{ $item->fecha }}
                            </td>

                            <td class="py-3 px-4">
                                <x-btn-edti-delt :edit-route="route('editVacuna', $item->id)" :delete-route="route('destroyVacuna', $item->id)" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex gap-2 mt-4">
            <x-btn-simple href="{{ route('exportarExcelVacunas') }}" type="violet">Excel</x-btn-simple>
            <x-btn-simple href="{{ route('exportarPdfVacunas') }}" type="indigo">PDF</x-btn-simple>
        </div>
        <div class="mt-4">
            {{ $vacuna->links('pagination::pagination') }}
        </div>
    @endif
</div>
