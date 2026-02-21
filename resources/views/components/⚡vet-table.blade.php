<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\veterinary;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';
    public $colegiaturaF = '';
    public $specialtyF = '';
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function with()
    {
        $veterinary = veterinary::query()
            ->when($this->search, function ($query) {
                $query
                    ->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    ->orWhere('cedula', 'like', '%' . $this->search . '%')
                    ->orWhere('telefono', 'like', '%' . $this->search . '%')
                    ->orWhere('correo', 'like', '%' . $this->search . '%');
            })
            ->when($this->colegiaturaF, function ($query) {
                $query->where('id_tuition', $this->colegiaturaF);
            })
            ->when($this->specialtyF, function ($query) {
                $query->where('especialidad_id', $this->specialtyF);
            })
            ->paginate(4);

        return [
            'veterinary' => $veterinary,
        ];
    }

    public function limpiarFiltros()
    {
        $this->reset(['search', 'colegiaturaF', 'specialtyF']);
        $this->resetPage();
    }
};
?>
<div class="w-full">
    <div class="w-full mb-2 p-2">
        @include('partials.Vet.VetFilter')
    </div>
    @if ($veterinary->isEmpty())
        <div class="w-full flex flex-col items-center justify-center py-6 md:py-12 px-4 text-center text-gray-400">
            <x-mensaje-defoult type="sky">
                veterinarios
            </x-mensaje-defoult>
        </div>
    @else
        <div class="mt-4 overflow-x-auto rounded-xl border-3 border-sky-300 shadow-sm shadow-sky-100">
            <table class="w-full text-center border-collapse">
                <thead class="bg-sky-700 text-white sticky top-0 z-10 shadow-md">
                    <tr>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap">Nombre y Apellido</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap hidden md:table-cell">Contacto</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap">Cédula</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap hidden md:table-cell">Colegio</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap hidden md:table-cell">Especialidad</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-100 bg-white">
                    @foreach ($veterinary as $item1)
                        <tr class="h-16 hover:bg-sky-50 transition-colors">
                            <td class="px-4 text-gray-700 whitespace-nowrap">
                                {{ $item1->nombre }} {{ $item1->apellido }}
                            </td>
                            <td class="px-4 text-gray-700 whitespace-nowrap hidden md:table-cell">
                                <div class="flex flex-col gap-2 justify-center h-full">
                                    <div class="flex items-center gap-2 justify-center">
                                        <x-svg color="black" type="phone" /> {{ $item1->telefono }}
                                    </div>
                                    <div class="flex items-center gap-2 justify-center">
                                        <x-svg color="black" type="mail" /> {{ $item1->correo }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 text-gray-700 whitespace-nowrap">{{ $item1->cedula }}</td>
                            <td class="px-4 whitespace-nowrap font-medium text-sky-600 hidden md:table-cell">
                                <div class="flex flex-col gap-1 justify-center">
                                    <span>{{ $item1->tuition->name }}</span>
                                    <span class="text-xs text-gray-500">{{ $item1->MPPS }}</span>
                                </div>
                            </td>
                            <td class="px-4 text-sky-700 font-bold whitespace-nowrap hidden md:table-cell">
                                {{ $item1->specialty->name }}
                            </td>
                            <td class="px-4">
                                <div class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                    <x-btn-edti-delt :view-route="route('user.veterinaryMore', $item1->id)" :delete-route="route('deleteVeterinary', $item1->id)" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 px-4 pb-4">
                {{ $veterinary->links('pagination::pagination') }}
            </div>
        </div>
    @endif
</div>
