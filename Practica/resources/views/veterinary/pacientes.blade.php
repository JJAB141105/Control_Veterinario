<x-dashadmin title="Mis Pacientes y Citas">
    <div class="w-full flex flex-col gap-6 p-2 md:p-6">

        <div
            class="w-full bg-white rounded-xl shadow-xl shadow-teal-100 border-4 border-teal-100 hover:border-teal-200 transition-all duration-300 p-4 md:p-6">

            <div
                class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 border-b border-teal-100 pb-4">
                <div>
                    <h2 class="text-2xl font-bold text-black-700">Agenda de Consultas</h2>
                    <p class="text-gray-500 text-sm">Listado de citas asignadas a tu usuario especialista.</p>
                </div>
                <div class="flex items-center gap-2 bg-teal-50 px-4 py-2 rounded-lg border border-teal-100">
                    <span class="text-teal-700 font-bold uppercase text-xs">Veterinario:</span>
                    <span class="text-teal-900 font-medium text-sm">
                        {{ Auth::guard('veterinary')->user()->nombre }}
                        {{ Auth::guard('veterinary')->user()->apellido }}
                    </span>
                </div>
            </div>

            <livewire:citas-table-vet />

        </div>
    </div>
</x-dashadmin>
