@php
    $colorClass = match ($title ?? '') {
        'Vacunas' => 'text-violet-600',
        'Editar Vacuna' => 'text-violet-600',
        'Usuarios' => 'text-sky-600',
        'Editar Dueño' => 'text-emerald-600',
        'Editar Veterinario' => 'text-sky-600',
        'Perfil del Veterinario' => 'text-sky-600',
        'Perfil del Dueño' => 'text-emerald-600',
        'Gestion de Citas' => 'text-teal-600',
        'Editar Cita' => 'text-teal-600',
        'Estadisticas' => 'text-amber-600',
        'Tratamientos' => 'text-red-600',
        'Editar Tratamiento' => 'text-red-600',
        'Configuración' => 'text-purple-600',
        'Catalogo de Vacunas' => 'text-violet-600',
        'Historial de Tratamientos' => 'text-red-600',
        'Mis Pacientes y Citas' => 'text-teal-600',
        'Error' => 'text-red-600',
        'Registrar Tratamiento' => 'text-red-600',
        default => 'text-emerald-600',
    };
@endphp
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel de Control' }}</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('all.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @livewireStyles
</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased" x-data="{ sidebarOpen: false, profileOpen: false }">

    <div class="flex h-screen overflow-hidden">

        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900/80 z-40 lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 shadow-lg transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col">

            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-800 bg-gray-900">
                <a class="flex items-center gap-2" href="{{ route('admin') }}">
                    <div class="bg-emerald-500 p-1.5 rounded-full flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 3H5c-1.1 0-1.99.9-1.99 2L3 19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-1 11h-4v4h-4v-4H6v-4h4V6h4v4h4v4z" />
                        </svg>
                    </div>
                    <div class="text-xl font-bold text-white tracking-wide">
                        <span class="text-emerald-400">ZOO</span>CARE
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 px-3 space-y-2 mt-6 overflow-y-auto">
                @if (Auth::guard('web')->check())
                    <a href="{{ route('admin') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('admin') || request()->routeIs('veterinary')
                        ? 'bg-gray-800 text-white border-l-4 border-emerald-400'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin') || request()->routeIs('admin.*') || request()->routeIs('veterinary') ? 'text-emerald-400' : 'text-gray-500 group-hover:text-emerald-400' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                        </svg>
                        <span>Inicio</span>
                    </a>

                    <a href="{{ route('user') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('user') || request()->routeIs('user.*')
                        ? 'bg-gray-800 text-white border-l-4 border-sky-400'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('user') || request()->routeIs('user.*') ? 'text-sky-400' : 'text-gray-500 group-hover:text-sky-400' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z" />
                        </svg>
                        <span>Usuarios</span>
                    </a>

                    <a href="{{ route('vacuna') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('vacuna') || request()->routeIs('editVacuna')
                        ? 'bg-gray-800 text-white border-l-4 border-violet-500'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('vacuna') || request()->routeIs('editVacuna') ? 'text-violet-500' : 'text-gray-500 group-hover:text-violet-500' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19.4 6.7l-1.1-1.1c-.4-.4-1-.4-1.4 0L7.1 15.4c-.4.4-.4 1 0 1.4l1.1 1.1c.4.4 1 .4 1.4 0l9.8-9.8c.4-.4.4-1 0-1.4zM22 4.1L19.9 2 18.5 3.4 20.6 5.5 22 4.1zM6.4 17.5l-3.2 3.2 1.4 1.4 3.2-3.2-1.4-1.4z" />
                        </svg>
                        <span>Vacunas</span>
                    </a>

                    <a href="{{ route('admin.tratamientos') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('admin.tratamientos') || request()->routeIs('admin.tratamientos.*')
                        ? 'bg-gray-800 text-white border-l-4 border-red-500'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.tratamientos') || request()->routeIs('admin.tratamientos.*') ? 'text-red-500' : 'text-gray-500 group-hover:text-red-500' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        <span>Tratamientos</span>
                    </a>
                    <a href="{{ route('citas') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('citas') || request()->routeIs('citas.*')
                        ? 'bg-gray-800 text-white border-l-4 border-teal-500'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('citas') || request()->routeIs('citas.*') ? 'text-teal-500' : 'text-gray-500 group-hover:text-teal-500' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zm-7-2h2v-3h3v-2h-3v-3h-2v3H9v2h3z" />
                        </svg>
                        <span>Citas</span>

                    </a>
                @elseif (Auth::guard('veterinary')->check())
                    <a href="{{ route('veterinary.home') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('veterinary.home')
                        ? 'bg-gray-800 text-white border-l-4 border-emerald-400'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('veterinary.home') ? 'text-emerald-400' : 'text-gray-500 group-hover:text-emerald-400' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                        </svg>
                        <span>Inicio</span>
                    </a>

                    <a href="{{ route('veterinary.vacunas') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('veterinary.vacunas') || request()->routeIs('veterinary.editVacuna')
                        ? 'bg-gray-800 text-white border-l-4 border-violet-500'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('veterinary.vacunas') || request()->routeIs('veterinary.seditVacuna') ? 'text-violet-500' : 'text-gray-500 group-hover:text-violet-500' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19.4 6.7l-1.1-1.1c-.4-.4-1-.4-1.4 0L7.1 15.4c-.4.4-.4 1 0 1.4l1.1 1.1c.4.4 1 .4 1.4 0l9.8-9.8c.4-.4.4-1 0-1.4zM22 4.1L19.9 2 18.5 3.4 20.6 5.5 22 4.1zM6.4 17.5l-3.2 3.2 1.4 1.4 3.2-3.2-1.4-1.4z" />
                        </svg>
                        <span>Vacunas Disponibles</span>
                    </a>

                    <a href="{{ route('veterinary.tratamientos') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('veterinary.tratamientos') || request()->routeIs('veterinary.tratamientos.*')
                        ? 'bg-gray-800 text-white border-l-4 border-red-500'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('veterinary.tratamientos') || request()->routeIs('veterinary.tratamientos.*') ? 'text-red-500' : 'text-gray-500 group-hover:text-red-500' }}"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        <span>Tratamientos</span>
                    </a>

                    <a href="{{ route('veterinary.citas') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                    {{ request()->routeIs('veterinary.citas') || request()->routeIs('veterinary.citas.*')
                        ? 'bg-gray-800 text-white border-l-4 border-teal-500'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('veterinary.citas') || request()->routeIs('veterinary.citas.*') ? 'text-teal-500' : 'text-gray-500 group-hover:text-teal-500' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zm-7-2h2v-3h3v-2h-3v-3h-2v3H9v2h3z" />
                        </svg>
                        <span>Mis Citas</span>
                    </a>
                @endif

                @if (Auth::guard('web')->check() || Auth::guard('veterinary')->check())
                    <a href="{{ route('admin.statistics') }}"
                        class="flex items-center space-x-3 py-2.5 px-4 text-sm font-medium rounded-lg transition-all duration-200 
                 {{ request()->routeIs('admin.statistics') ? 'bg-gray-800 text-white border-l-4 border-amber-400' : 'text-gray-400 hover:bg-gray-800 hover:text-white border-l-4 border-transparent' }}">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('admin.statistics') ? 'text-amber-400' : 'text-gray-500 group-hover:text-amber-400' }}"
                            fill="currentColor" viewBox="0 0 24 24">
                            <path d="M10 20h4V4h-4v16zm-6 0h4v-8H4v8zM16 9v11h4V9h-4z" />
                        </svg>
                        <span>Estadísticas</span>
                    </a>
                @endif

            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">

            <header
                class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm sticky top-0 z-30">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <h1 class="text-xl font-bold text-gray-800">
                        Panel <span class="hidden sm:inline">de Control</span>
                        <span class="text-gray-300 mx-2">|</span>
                        <span class="{{ $colorClass ?? 'text-emerald-600' }}">{{ $title ?? 'Admin' }}</span>
                    </h1>
                </div>

                <div class="flex items-center gap-4">

                    <div class="h-6 w-px bg-gray-300 hidden sm:block"></div>

                    @php
                        $userName = 'Usuario';
                        if (Auth::guard('web')->check()) {
                            $userName = Auth::guard('web')->user()->name;
                        } elseif (Auth::guard('veterinary')->check()) {
                            $userName = Auth::guard('veterinary')->user()->nombre;
                        }
                        $userInitial = strtoupper(substr($userName, 0, 1));
                    @endphp

                    <div class="relative" x-data="{ profileOpen: false }">
                        <button @click="profileOpen = !profileOpen"
                            class="flex items-center gap-2 focus:outline-none">
                            <span class="text-sm font-medium text-gray-700 hidden sm:block">
                                {{ $userName }}
                            </span>
                            <div
                                class="h-9 w-9 rounded-full bg-violet-100 text-violet-600 flex items-center justify-center font-bold border border-violet-200">
                                {{ $userInitial }}
                            </div>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="profileOpen" @click.away="profileOpen = false"
                            x-transition:enter="transition ease-out duration-100"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-gray-100 z-50"
                            style="display: none;">

                            <div class="px-4 py-2 border-b border-gray-100 sm:hidden">
                                <p class="text-sm text-gray-500">Conectado como</p>
                                <p class="text-sm font-bold text-gray-800 truncate">
                                    {{ $userName }}
                                </p>
                            </div>

                            <a href="{{ route('adminconfig') }}"
                                class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-emerald-600">
                                Configuraciones
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-red-600 transition focus:outline-none">
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 md:p-6">
                {{ $slot }}
            </main>
            @livewireScripts
        </div>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('alert', (event) => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    },
                    customClass: {
                        popup: 'colored-toast rounded-xl shadow-lg border border-gray-100'
                    }
                });

                Toast.fire({
                    icon: event.type,
                    title: event.message
                });
            });
        });

        @if (session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                },
                customClass: {
                    popup: 'colored-toast rounded-xl shadow-lg border border-gray-100'
                }
            });

            Toast.fire({
                icon: 'success',
                title: '{{ session('success') }}'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: '{{ session('error') }}',
                text: 'Verifique los datos e intente nuevamente',
            });
        @endif
    </script>
</body>

</html>
