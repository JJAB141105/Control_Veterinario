<x-dashadmin title="Inicio">

    <div class="flex flex-col items-center justify-center gap-2 mb-6 px-1">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 hidden md:block">Bienvenido al panel de control de</h1>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 block md:hidden">Bienvenido a</h1>
        <span class="text-2xl md:text-3xl font-bold text-gray-800"><span class="text-emerald-600">ZOO</span>-Admin</span>
    </div>

    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4 px-1 text-gray-800">Información Rápida</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('user') }}" class="text-sm font-medium text-gray-500 hover:text-emerald-600">Total
                        Usuarios</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $totalUserCount }}</p>
                </div>
                <a href="{{ route('user') }}"
                    class="bg-emerald-100 p-3 rounded-full hover:bg-emerald-200 transition-colors">
                    <x-svg type="person" color="emerald" class="w-6 h-6" />
                </a>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('vacuna') }}"
                        class="text-sm font-medium text-gray-500 hover:text-violet-600">Total Vacunas</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $vacunaCount }}</p>
                </div>
                <a href="{{ route('vacuna') }}"
                    class="bg-violet-100 p-3 rounded-full hover:bg-violet-200 transition-colors">
                    <x-svg type="vacuna" color="violet" class="w-6 h-6" />
                </a>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('admin.tratamientos') }}"
                        class="text-sm font-medium text-gray-500 hover:text-red-600">Tratamientos</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $tratamientoCount }}</p>
                </div>
                <a href="{{ route('admin.tratamientos') }}"
                    class="bg-red-100 p-3 rounded-full hover:bg-red-200 transition-colors">
                    <x-svg type="tratamiento" color="red" class="w-6 h-6" />
                </a>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('citas') }}" class="text-sm font-medium text-gray-500 hover:text-indigo-600">Total
                        Citas</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $citaCount }}</p>
                </div>
                <a href="{{ route('citas') }}"
                    class="bg-indigo-100 p-3 rounded-full hover:bg-indigo-200 transition-colors">
                    <x-svg type="cita" color="indigo" class="w-6 h-6" />
                </a>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 w-full mb-8">

        <div class="w-full lg:w-1/2 flex flex-col">
            <div class="flex items-center justify-between mb-4 px-1">
                <h2 class="text-lg font-semibold text-gray-800">
                    <span class="text-emerald-600">Usuarios</span> recientes
                </h2>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 flex-1 flex flex-col">
                <div class="overflow-x-auto w-full rounded-t-3xl">
                    <table class="w-full text-center border-collapse">
                        <thead class="bg-emerald-700 text-white">
                            <tr>
                                <th class="py-3 px-3 font-semibold text-sm whitespace-nowrap">Nombre</th>
                                <th class="py-3 px-3 font-semibold text-sm whitespace-nowrap">Rol</th>
                                <th class="py-3 px-3 font-semibold text-sm whitespace-nowrap">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @foreach ($totalUsersList->take(4) as $user)
                                <tr class="h-14 hover:bg-emerald-50 transition-colors">
                                    <td class="px-3 text-gray-700 text-sm whitespace-nowrap">
                                        {{ $user->nombre }} {{ $user->apellido }}
                                    </td>
                                    <td class="px-3 whitespace-nowrap">
                                        @if ($user->MPPS)
                                            <span
                                                class="px-2 py-1 text-xs font-bold text-sky-700 bg-sky-100 rounded-full">Vet</span>
                                        @else
                                            <span
                                                class="px-2 py-1 text-xs font-bold text-emerald-700 bg-emerald-100 rounded-full">Dueño</span>
                                        @endif
                                    </td>
                                    <td class="px-3 text-gray-700 whitespace-nowrap">
                                        <div class="flex justify-center scale-90">
                                            <x-btn-edti-delt :view-route="route('user.ownerMore', $user->id)" :edit-route="route('user.editOwner', $user->id)" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-50 flex justify-center">
                    <x-btn-simple type="emerald" :href="route('user')" class="w-full md:w-auto text-center text-sm">
                        Ver todos
                    </x-btn-simple>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex flex-col">
            <div class="flex items-center justify-between mb-2 px-1">
                <h2 class="text-base md:text-lg font-semibold text-gray-800">
                    <span class="text-violet-600">Vacunas</span> más usadas en tratamientos
                </h2>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 flex-1 flex flex-col">
                <div id="barChartContainer" class="relative">
                    <div class="overflow-x-auto pb-4">
                        <div style="min-width: {{ count($labels ?? []) * 60 }}px;">
                            <canvas id="appointmentsChart" style="height: 256px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const labels = {!! json_encode($labels ?? []) !!};
        const datasets = {!! json_encode($datasets ?? []) !!};

        const ctx = document.getElementById('appointmentsChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 2,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                elements: {
                    bar: {
                        borderRadius: 6
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>

    <div class="w-full mb-8">
        <div class="flex items-center justify-between mb-4 px-1">
            <h2 class="text-base md:text-lg font-semibold text-gray-800">
                <span class="text-indigo-600">Citas</span> recientes
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100">
            <div class="overflow-x-auto w-full rounded-t-3xl">
                <table class="w-full text-center border-collapse">
                    <thead class="bg-indigo-700 text-white">
                        <tr>
                            <th class="py-3 px-4 font-semibold text-sm whitespace-nowrap">Estado</th>
                            <th class="py-3 px-4 font-semibold text-sm whitespace-nowrap hidden md:table-cell">Dueño
                            </th>
                            <th class="py-3 px-4 font-semibold text-sm whitespace-nowrap hidden md:table-cell">
                                Veterinario</th>
                            <th class="py-3 px-4 font-semibold text-sm whitespace-nowrap md:hidden">Dueño | Veterinario
                            </th>
                            <th class="py-3 px-4 font-semibold text-sm whitespace-nowrap">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-indigo-50">
                        @foreach ($cita->take(4) as $citas)
                            <tr class="h-14 hover:bg-indigo-50 transition-colors">
                                <td class="md:px-4 whitespace-nowrap">
                                    @if ($citas->estado == 'Pendiente')
                                        <span
                                            class="bg-orange-100 text-orange-700 py-1 px-3 rounded-full text-xs font-bold border border-orange-200">
                                            Pendiente
                                        </span>
                                    @elseif ($citas->estado == 'Atendida')
                                        <span
                                            class="bg-emerald-100 text-emerald-700 py-1 px-3 rounded-full text-xs font-bold border border-emerald-200">
                                            Atendida
                                        </span>
                                    @elseif ($citas->estado == 'Cancelada')
                                        <span
                                            class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold border border-red-200">
                                            Cancelada
                                        </span>
                                    @endif
                                </td>
                                <td class="md:px-4 text-gray-700 text-sm whitespace-nowrap hidden md:table-cell">
                                    {{ $citas->owner->nombre }}
                                </td>
                                <td class="md:px-4 text-gray-700 text-sm whitespace-nowrap hidden md:table-cell">
                                    {{ $citas->veterinary->nombre }}</td>
                                <td class="md:px-4 text-gray-700 whitespace-nowrap md:hidden">
                                    {{ $citas->owner->nombre }} | {{ $citas->veterinary->nombre }}</td>
                                <td class="md:px-4 text-gray-700 whitespace-nowrap">
                                    <div class="flex md:flex-row flex-col justify-center md:scale-100 scale-120">
                                        <x-btn-edti-delt :edit-route="route('citas.editCita', $citas->id)" />
                                        <x-btn-edti-delt :view-route="route('citas.citasmore', $citas->id)" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-50 flex justify-center">
                <x-btn-simple type="indigo" :href="route('citas')" class="w-full md:w-auto text-center text-sm">
                    Ver todas las citas
                </x-btn-simple>
            </div>
        </div>
    </div>

</x-dashadmin>
