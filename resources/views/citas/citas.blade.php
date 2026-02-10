<x-dashadmin title="Gestion de Citas">

    <div
        class="w-full bg-white rounded-xl shadow-xl shadow-indigo-100 border-4 border-indigo-100 py-4 md:p-8 hover:border-indigo-300 transition-colors duration-300">
        <div class="text-center md:text-left  mb-4">
            <h1 class="text-2xl font-bold text-gray-700">Gestion de Citas</h1>
            <p class="text-gray-500">Aqui puedes gestionar las citas de los usuarios</p>
        </div>
        <div class="w-full mb-2">
            <livewire:cita-table-admin :citas="$citas->getCollection()" />
        </div>
    </div>

</x-dashadmin>
