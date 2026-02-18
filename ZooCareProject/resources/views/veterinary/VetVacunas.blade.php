<x-dashadmin title="Catalogo de Vacunas">
    <div
        class="border-4 border-violet-100 p-6 hover:border-violet-300 transition ease-in-out duration-300 shadow-lg shadow-violet-100 rounded-xl w-full">
        <div class="mb-6 border-b border-violet-100 pb-4">
            <h2 class="text-2xl font-bold text-gray-800">Vacunas Disponibles</h2>
            <p class="text-gray-500 text-sm">Consulta las vacunas en inventario para aplicar a tus pacientes.</p>
        </div>

        <livewire:vacunas-table-vet />
    </div>
</x-dashadmin>
