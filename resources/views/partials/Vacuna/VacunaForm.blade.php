<div
    class="px-4 border-violet-100 hover:border-violet-300 transition ease-in-out duration-300 shadow-xl shadow-violet-100 border-4 rounded-xl p-4 h-full w-full md:w-1/3">

    <div class="mb-4 md:text-left text-center">
        <h1 class="text-2xl font-bold">Registrar Vacuna</h1>
        <p class="text-sm text-gray-600">Formulario para registrar una vacuna</p>
    </div>

    <form action="{{ route('storeVacuna') }}" method="POST">

        <div class="flex flex-col gap-2 w-full">

            @csrf

            <x-lable-text label="Nombre" for="nombre" placeholder="Nombre de la vacuna" type="text" name="nombre"
                id="nombre" class="violet" required="true" />

            <x-list-esp type="category" razon="create" />


            <div class="w-full">
                <label for="dosis" class="block text-sm font-semibold text-gray-700 mb-2">Dosis (max 200)</label>
                <input type="number" name="dosis" id="dosis" placeholder="123"
                    wire:model.live.debounce.300ms="dosis" autocomplete="off"
                    class="w-full rounded-lg border border-gray-300 pl-4 pr-4 py-2.5 text-gray-700 focus:border-violet-500 focus:ring-2 focus:ring-violet-200 outline-none transition-all"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/^0+/, ''); 
                if(this.value > 200) this.value = 200;">
            </div>

            <x-lable-text label="Fecha de Vencimiento" for="fecha" placeholder="Fecha de vencimiento" type="date"
                name="fecha" id="fecha" class="violet" required="true" />

            <x-btn-simple type="violet">Registrar</x-btn-simple>
        </div>
    </form>
</div>
