<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Owner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

new class extends Component {
    use WithPagination;

    protected $paginationTheme = 'tailwind';
    public $search = '';
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function with()
    {
        $owner = Owner::query()
            ->when($this->search, function ($query) {
                $query
                    ->where('nombre', 'like', '%' . $this->search . '%')
                    ->orWhere('apellido', 'like', '%' . $this->search . '%')
                    ->orWhere('cedula', 'like', '%' . $this->search . '%')
                    ->orWhere('telefono', 'like', '%' . $this->search . '%')
                    ->orWhere('correo', 'like', '%' . $this->search . '%');
            })
            ->paginate(6);

        return [
            'owner' => $owner,
        ];
    }

    public function limpiarFiltros()
    {
        $this->reset(['search']);
        $this->resetPage();
    }
};
?>
<div class="w-full">
    <div class="w-full mb-2 p-2">
        @include('partials.Owner.OwnerFilter')
    </div>
    @if ($owner->isEmpty())
        <div class="w-full flex flex-col items-center justify-center py-6 md:py-12 px-4 text-center text-gray-400">
            <x-mensaje-defoult type="emerald">
                dueños
            </x-mensaje-defoult>
        </div>
    @else
        <div class="mt-4 overflow-x-auto rounded-xl border-3 border-emerald-300 shadow-sm shadow-emerald-100">
            <table class="w-full text-center border-collapse">
                <thead class="bg-emerald-600 text-white sticky top-0 z-10 shadow-md">
                    <tr>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap">Nombre y Apellido</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap">Cédula</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap hidden md:table-cell">Teléfono</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap hidden md:table-cell">Correo</th>
                        <th class="py-4 px-4 font-semibold whitespace-nowrap">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100 bg-white">
                    @foreach ($owner as $item2)
                        <tr class="h-16 hover:bg-emerald-50 transition-colors">
                            <td class="px-4 text-gray-700 whitespace-nowrap">
                                {{ $item2->nombre }} {{ $item2->apellido }}
                            </td>
                            <td class="px-4 text-gray-700 whitespace-nowrap">{{ $item2->cedula }}</td>
                            <td class="px-4 text-gray-700 whitespace-nowrap hidden md:table-cell">{{ $item2->telefono }}
                            </td>
                            <td class="px-4 text-gray-700 whitespace-nowrap hidden md:table-cell">{{ $item2->correo }}
                            </td>
                            <td class="px-4">
                                <div class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                    <x-btn-edti-delt :view-route="route('user.ownerMore', $item2->id)" :delete-route="route('deleteOwner', $item2->id)" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-2 px-4 pb-4">
            {{ $owner->links('pagination::pagination') }}
        </div>
    @endif

</div>
