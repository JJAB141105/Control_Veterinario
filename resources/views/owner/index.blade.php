<x-dashownerjs>
    <div class="w-full bg-emerald-50/50 rounded-2xl p-6 mb-8 border border-emerald-100">
        <div class="flex flex-col items-center text-center">
            <h1 class="text-2xl lg:text-3xl font-bold text-emerald-950 mb-2">
                Bienvenido,
                @auth
                    <span class="text-emerald-600">{{ Auth::guard('owner')->user()->nombre }}
                        {{ Auth::guard('owner')->user()->apellido }}</span>
                @else
                    Invitado
                @endauth
            </h1>
            <p class="text-emerald-800/70 text-sm lg:text-base font-medium">
                Gestiona la salud y el bienestar de tus mascotas desde aquí
            </p>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row w-full justify-center gap-6 lg:gap-8 mb-8 px-2">

        <div
            class="w-full lg:w-1/3 bg-white border border-gray-100 shadow-lg shadow-emerald-100/50 p-5 rounded-2xl h-fit">
            <div class="flex justify-between items-center mb-6 pb-4 border-b border-gray-50">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    Mascotas Registradas
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                @include('partials.Pet.PetList', ['mascotas' => $mascotas])
            </div>

            <div class="mt-2">
                <a href="{{ route('owner.pet') }}"
                    class="group w-full border-2 border-dashed border-emerald-200 rounded-xl p-3 flex items-center justify-center gap-2 text-emerald-600 hover:bg-emerald-50 hover:border-emerald-400 transition-all duration-300">
                    <div class="bg-emerald-100 p-1.5 rounded-full group-hover:scale-110 transition-transform">
                        <x-svg type="plus" color="emerald" />
                    </div>
                    <span class="text-sm font-bold">Registrar nueva mascota</span>
                </a>
            </div>
        </div>

        <div class="w-full lg:w-2/3">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 px-2">
                <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    Historial de Citas
                </h2>
                <div
                    class="flex flex-wrap gap-3 text-xs font-medium text-gray-500 bg-white px-3 py-1.5 rounded-full shadow-sm border border-gray-100">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-400"></span>Pendiente
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Atendida
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>Cancelada
                    </span>
                </div>
            </div>

            <div class="bg-white border border-gray-100 shadow-lg shadow-emerald-100/50 rounded-2xl overflow-hidden">
                @include('partials.Owner.OwnerCitasIndex', ['citas' => $citas])

                <div class="mt-4">
                    <a href="{{ route('citasOwner') }}"
                        class="group w-full border-2 border-dashed border-emerald-200 rounded-xl p-3 flex items-center justify-center gap-2 text-emerald-600 hover:bg-emerald-50 hover:border-emerald-400 transition-all duration-300">
                        <div class="bg-emerald-100 p-1.5 rounded-full group-hover:scale-110 transition-transform">
                            <x-svg type="plus" color="emerald" />
                        </div>
                        <span class="text-sm font-bold">Registrar nueva cita</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-dashownerjs>
