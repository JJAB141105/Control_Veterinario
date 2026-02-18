<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('all.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>ZOOCARE | Dueño</title>
</head>

<body class="min-h-screen flex flex-col text-lg bg-gray-50 font-sans">

    <header class="shadow-md sticky top-0 bg-white z-50" x-data="{ mobileMenuOpen: false }">

        <nav class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">

                <a class="text-3xl md:text-4xl font-bold flex items-center gap-1" href="{{ route('owner') }}">
                    <span class="text-emerald-500">ZOO</span><span class="text-slate-700">CARE</span>
                    <span
                        class="text-emerald-500 text-sm md:text-lg border-l-2 border-gray-300 pl-2 ml-2 font-medium">{{ Auth::user()->nombre }}</span>
                </a>

                <div class="hidden md:flex items-center gap-4">
                    <div
                        class="relative group px-2 flex items-center gap-2 rounded-full p-2 hover:bg-emerald-50 transition ease-in-out duration-300 cursor-pointer border border-transparent hover:border-emerald-100">

                        <div
                            class="relative flex items-center justify-center w-5 h-5 bg-emerald-100 rounded-full text-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor"
                                class="w-3 h-3 transition-transform duration-300 group-hover:rotate-180">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </div>

                        <span class="font-medium text-gray-700 group-hover:text-emerald-600">Mi cuenta</span>

                        <div
                            class="absolute right-0 top-full pt-2 w-56 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 transform group-hover:translate-y-0 translate-y-2">
                            <div
                                class="bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100 ring-1 ring-black ring-opacity-5">
                                <ul class="flex flex-col text-sm text-gray-700">
                                    <li><a href="{{ route('owner') }}"
                                            class="block px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 transition">Inicio</a>
                                    </li>
                                    <li><a href="{{ route('acountOwner') }}"
                                            class="block px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 transition">Ver
                                            Perfil</a></li>
                                    <li><a href="{{ route('owner.pet') }}"
                                            class="block px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 transition">Mis
                                            Mascotas</a></li>
                                    <li><a href="{{ route('citasOwner') }}"
                                            class="block px-4 py-3 hover:bg-emerald-50 hover:text-emerald-700 transition">Mis
                                            Citas</a></li>
                                    <li class="border-t border-gray-100">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="block px-4 py-3 text-red-500 hover:bg-red-50 hover:text-red-700 transition font-medium">Cerrar
                                                Sesión</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="md:hidden text-gray-600 hover:text-emerald-500 focus:outline-none p-2">
                    <svg x-show="!mobileMenuOpen" class="w-8 h-8" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-8 h-8" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <div x-show="mobileMenuOpen" x-collapse x-cloak class="md:hidden mt-4 border-t border-gray-100 pt-4 pb-2">
                <div class="flex flex-col space-y-2">
                    <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Navegación</p>
                    <a href="{{ route('owner') }}"
                        class="px-4 py-2 rounded-lg hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 font-medium">Inicio</a>
                    <a href="{{ route('acountOwner') }}"
                        class="px-4 py-2 rounded-lg hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 font-medium">Ver
                        Perfil</a>
                    <a href="{{ route('owner.pet') }}"
                        class="px-4 py-2 rounded-lg hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 font-medium">Mis
                        Mascotas</a>
                    <a href="{{ route('citasOwner') }}"
                        class="px-4 py-2 rounded-lg hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 font-medium">Mis
                        Citas</a>
                    <div class="border-t border-gray-100 my-2"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 rounded-lg text-red-500 hover:bg-red-50 hover:text-red-700 font-medium flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-1 w-full">
        {{ $slot }}
    </main>

    <footer class="bg-emerald-700 text-white mt-auto">
        <div class="container mx-auto py-10 px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <section class="flex flex-col gap-4 text-center md:text-left items-center md:items-start">
                    <h2 class="text-4xl font-bold tracking-tight">ZOOCARE</h2>
                    <p class="text-emerald-100 text-sm leading-relaxed max-w-xs">
                        Cuidamos a quienes más amas con tecnología y corazón. Tu clínica veterinaria de confianza.
                    </p>
                    <ul class="flex items-center gap-4 mt-2">
                        <li>
                            <a class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-emerald-500 hover:scale-110 transition-all duration-300"
                                href="https://api.whatsapp.com/send?phone=5273415930">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-emerald-500 hover:scale-110 transition-all duration-300"
                                href="#">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                </svg>
                            </a>
                        </li>
                        <li>
                            <a class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-emerald-500 hover:scale-110 transition-all duration-300"
                                href="https://www.instagram.com/centroveterinariozoocare/">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.069-4.85.069-3.204 0-3.584-.012-4.849-.069-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                        </li>
                    </ul>
                </section>

                <section class="flex flex-col gap-4 text-center md:text-left items-center md:items-start">
                    <h2 class="text-xl font-bold uppercase tracking-wide border-b-2 border-emerald-600 pb-1">De Interés
                    </h2>
                    <ul class="space-y-2 text-emerald-100">
                        <li>
                            <a href="{{ route('owner.pet') }}"
                                class="flex items-center gap-2 hover:text-white hover:translate-x-1 transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                                Mascotas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('citasOwner') }}"
                                class="flex items-center gap-2 hover:text-white hover:translate-x-1 transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                                Citas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('acountOwner') }}"
                                class="flex items-center gap-2 hover:text-white hover:translate-x-1 transition-all duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                                Mi Cuenta
                            </a>
                        </li>

                    </ul>
                </section>

                <section class="flex flex-col gap-4 text-center md:text-left items-center md:items-start">
                    <h2 class="text-xl font-bold uppercase tracking-wide border-b-2 border-emerald-600 pb-1">
                        Contáctanos</h2>
                    <ul class="space-y-3 text-emerald-100">
                        <li>
                            <a class="flex gap-3 items-center hover:text-white transition-colors" href="#">
                                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                </svg>
                                <span class="text-sm">Av. Principal Los Olivos #123</span>
                            </a>
                        </li>
                        <li>
                            <a class="flex gap-3 items-center hover:text-white transition-colors" href="#">
                                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z" />
                                </svg>
                                <span class="text-sm">Lun - Sab: 8am - 6pm</span>
                            </a>
                        </li>
                        <li>
                            <a class="flex gap-3 items-center hover:text-white transition-colors"
                                href="mailto:info.zoocare@gmail.com">
                                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                </svg>
                                <span class="text-sm">info.zoocare@gmail.com</span>
                            </a>
                        </li>
                    </ul>
                </section>
            </div>

            <div class="mt-10 pt-6 border-t border-emerald-600 text-center text-sm text-emerald-200">
                <p>&copy; 2026 Zoocare. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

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
