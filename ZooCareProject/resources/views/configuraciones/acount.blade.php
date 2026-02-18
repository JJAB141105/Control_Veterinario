<x-dashowner>
    <div class="p-4">
        @php
            $user = Auth::guard('owner')->user();
            $iniciales = strtoupper(substr($user->nombre, 0, 1) . substr($user->apellido, 0, 1));
        @endphp

        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-emerald-950">Configuración de Cuenta</h1>
                <p class="text-gray-500 text-sm">Gestiona tu información personal y privacidad</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div
                    class="bg-white rounded-2xl shadow-lg shadow-emerald-100/50 border border-gray-100 overflow-hidden relative">

                    <div class="h-24 bg-emerald-400"></div>

                    <div class="px-6 pb-6 text-center relative">
                        <div class="w-24 h-24 mx-auto -mt-12 bg-white p-1.5 rounded-full shadow-md">
                            <div
                                class="w-full h-full bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 font-bold text-2xl border border-emerald-200">
                                {{ $iniciales }}
                            </div>
                        </div>

                        <h2 class="mt-3 text-xl font-bold text-gray-800">{{ $owner->nombre }} {{ $owner->apellido }}
                        </h2>
                        <p class="text-sm text-gray-500 mb-4">{{ $owner->correo }}</p>

                        <div class="flex justify-center gap-4 mb-6">
                            <div class="bg-gray-50 px-4 py-2 rounded-xl border border-gray-100">
                                <span class="block text-lg font-bold text-emerald-600">{{ $mascotas->count() }}</span>
                                <span class="text-xs text-gray-400 uppercase tracking-wide">Mascotas</span>
                            </div>
                            <div class="bg-gray-50 px-4 py-2 rounded-xl border border-gray-100">
                                <span class="block text-lg font-bold text-emerald-600">
                                    {{ $citas->count() }}
                                </span>
                                <span class="text-xs text-gray-400 uppercase tracking-wide">Citas realizadas</span>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs text-gray-400">
                                Miembro desde: <span
                                    class="text-gray-600 font-medium">{{ $owner->created_at->format('d/m/Y') }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-lg shadow-emerald-100/50 border border-gray-100 p-6 md:p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-emerald-900 pl-3">
                            Información Personal
                        </h3>

                        <x-btn-simple type="emerald" href="{{ route('editOwner', $owner->id) }}">
                            <i class="fa-regular fa-pen-to-square mr-2"></i> Editar Datos
                        </x-btn-simple>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <div class="border-b border-gray-50 pb-2">
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nombre
                                Completo</span>
                            <p class="text-gray-800 font-medium">{{ $owner->nombre }} {{ $owner->apellido }}</p>
                        </div>

                        <div class="border-b border-gray-50 pb-2">
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Cédula
                                de
                                Identidad</span>
                            <p class="text-gray-800 font-medium">{{ $owner->cedula }}</p>
                        </div>

                        <div class="border-b border-gray-50 pb-2">
                            <span
                                class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Teléfono
                                de contacto</span>
                            <p class="text-gray-800 font-medium">
                                {{ $owner->telefono }}
                            </p>
                        </div>

                        <div class="border-b border-gray-50 pb-2">
                            <span class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Correo
                                Electrónico</span>
                            <p class="text-gray-800 font-medium">{{ $owner->correo }}</p>
                        </div>

                        <div class="md:col-span-2 border-b border-gray-50 pb-2">
                            <span
                                class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Dirección
                                de Habitación</span>
                            <p class="text-gray-800 font-medium">
                                <i class="fa-solid fa-location-dot text-emerald-400 mr-1 text-xs"></i>
                                {{ $owner->direccion }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-red-50 rounded-2xl border border-red-100 p-6">
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                        <div>
                            <h4 class="text-red-700 font-bold mb-1">ELIMINAR CUENTA</h4>
                            <p class="text-red-600/70 text-sm">
                                Si eliminas tu cuenta, perderás el acceso a todos los historiales médicos de tus
                                mascotas.
                            </p>
                        </div>
                        <div class="shrink-0">
                            <form id="deleteAccountForm" action="{{ route('destroyOwner', $owner->id) }}"
                                method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition inline-block text-center">
                                    <i class="fa-solid fa-trash-can mr-2"></i> Eliminar Cuenta
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <script>
        document.getElementById('deleteAccountForm').addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: '¿Está seguro de realizar esta acción?',
                text: "Esta acción eliminará su cuenta y todos los datos asociados de forma permanente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar cuenta',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    title: '¡Excelente!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'Aceptar'
                });
            @endif
        });
    </script>
</x-dashowner>
