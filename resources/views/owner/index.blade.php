<x-dashowner>
    <div class="flex items-center justify-center text-center py-4 mb-4 lg:mb-6">
        <div class="inline-block border-b-2 border-gray-300 pb-2 mb-2">
            <p class="text-xl lg:text-2xl font-semibold">
                Bienvenido
                @auth
                    {{ Auth::guard('owner')->user()->nombre }} {{ Auth::guard('owner')->user()->apellido }}
                @else
                    Invitado
                @endauth
            </p>
            <p class="text-gray-500 text-sm lg:text-base">
                Aquí puedes ver la información de tu cuenta y tus mascotas
            </p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row w-full justify-center p-2 lg:p-4 gap-4 lg:gap-6">

        <div class="w-full lg:w-1/3 border border-gray-300 p-3 lg:p-4 rounded-lg bg-white h-fit">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold text-zoodark">Mascotas registradas</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @include('partials.Pet.PetList', ['mascotas' => $mascotas])
            </div>

            <div class="col-span-1 sm:col-span-2 mt-4">
                <a href="{{ route('owner.pet') }}"
                    class="w-full border-2 border-dashed border-gray-300 rounded-xl p-2 flex items-center justify-center gap-2 text-gray-400 hover:border-teal-500 hover:text-teal-500 transition group">
                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span class="text-sm font-medium">Registrar nueva mascota</span>
                </a>
            </div>
        </div>

        <div class="w-full lg:w-2/3 p-2 rounded-lg">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2 sm:gap-0">
                <h2 class="text-lg font-bold text-zoodark">Historial de Citas</h2>

                <div class="flex flex-wrap gap-2 text-gray-500 text-xs sm:text-sm">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full flex-shrink-0 bg-orange-500"></span>Pendiente
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full flex-shrink-0 bg-green-500"></span>Atendida
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full flex-shrink-0 bg-red-500"></span>Cancelada
                    </span>
                </div>
            </div>

            <div class="flex flex-col gap-2 border border-gray-300 rounded-2xl p-2 bg-white lg:bg-transparent">
                @include('partials.Owner.OwnerCitasIndex', ['citas' => $citas])
            </div>
        </div>
    </div>
</x-dashowner>
