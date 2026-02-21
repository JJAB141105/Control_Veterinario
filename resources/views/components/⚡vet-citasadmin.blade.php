<?php

use Livewire\Component;
use App\Models\cita;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

new class extends Component {
    public $veterinaryId;
    use WithPagination;
    public function mount($veterinaryId)
    {
        $this->veterinaryId = $veterinaryId;
    }
    public function render()
    {
        $citas = cita::where('id_veterinary', $this->veterinaryId)->with('pet', 'owner')->orderBy('created_at', 'desc')->paginate(4);

        return view('components.⚡vet-citasadmin', [
            'citas' => $citas,
        ]);
    }
};
?>

<div>
    @if ($citas->count() > 0)
        <div class="overflow-x-auto rounded-xl border border-sky-100 shadow-sm w-auto">
            <table class="w-full text-center min-w border-collapse">
                <thead class="bg-sky-600 text-white">
                    <tr>
                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm hidden md:table-cell">
                            Mascota</th>
                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm">Dueño</th>
                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm hidden md:table-cell">
                            Fecha</th>
                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm">Estado</th>
                        <th class="py-4 px-3 font-semibold whitespace-nowrap text-sm">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sky-50 bg-white">
                    @foreach ($citas as $item)
                        <tr class="hover:bg-sky-50 transition-colors">
                            <td
                                class="py-3 px-2 text-gray-700 whitespace-nowrap text-sm font-medium  hidden md:table-cell">
                                {{ $item->pet->nombre ?? $item->id_pet }}
                            </td>
                            <td class="py-3 md:px-3 px-1 text-gray-700 whitespace-nowrap text-sm flex-col md:flex-row ">
                                <div>{{ $item->owner->nombre }} {{ $item->owner->apellido }}</div>
                                <div class="md:hidden flex flex-col mt-1 space-y-0.5">
                                    <span class="text-xs text-sky-600 font-semibold flex items-center gap-1">
                                        {{ $item->pet->nombre ?? $item->id_pet }}
                                    </span>
                                    <span class="text-xs text-gray-400 flex items-center gap-1">
                                        {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 md:px-3 px-1 text-sm whitespace-nowrap hidden md:table-cell">
                                <span class="bg-gray-100 px-3 py-1 rounded text-gray-600 border border-gray-200">
                                    {{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="py-3 md:px-3 px-1 text-sm whitespace-nowrap">
                                @if ($item->estado == 'Pendiente')
                                    <span
                                        class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">Pendiente</span>
                                @elseif ($item->estado == 'Atendida')
                                    <span
                                        class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold border border-green-200">Atendida</span>
                                @elseif ($item->estado == 'Cancelada')
                                    <span
                                        class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">Cancelada</span>
                                @endif
                            </td>
                            <td class="py-3 md:px-3 px-1 whitespace-nowrap">
                                <div class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                    <x-btn-edti-delt :edit-route="route('citas.editCita', $item->id)" />
                                    <x-btn-edti-delt :download-route="route('downloadCitaPdf', $item->id)" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <x-mensaje-defoult type="sky">
            Citas
        </x-mensaje-defoult>
    @endif
    <div class="mt-8 px-4">
        {{ $citas->links('pagination::pagination') }}
    </div>
</div>
