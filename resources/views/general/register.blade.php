@extends('general.app')

@section('content')
    <div
        class="relative flex justify-center items-center min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8 overflow-hidden">

        <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/50 via-white to-teal-50/50 z-0"></div>

        <div
            class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob z-0">
        </div>

        <div
            class="absolute -bottom-24 -right-24 w-96 h-96 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000 z-0">
        </div>
        <div class="relative z-10 w-full max-w-3xl bg-white shadow-xl rounded-2xl p-6 md:p-10 border border-gray-100">

            <h4 class="text-center mb-8 text-emerald-600 text-2xl md:text-3xl font-bold tracking-tight">
                Crear cuenta en ZooCare
            </h4>

            <form method="POST" action="{{ route('owner.store') }}" novalidate autocomplete="off">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 mb-4">

                    <div>
                        <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nombre</label>
                        <input type="text" name="nombre" id="nombre" placeholder="Ej: Juan"
                            value="{{ old('nombre') }}" autocomplete="off"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('nombre') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('nombre')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="apellido" class="block text-sm font-semibold text-gray-700 mb-2">Apellido</label>
                        <input type="text" name="apellido" id="apellido" placeholder="Ej: Gabriel" autocomplete="off"
                            value="{{ old('apellido') }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('apellido') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('apellido')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="cedula" class="block text-sm font-semibold text-gray-700 mb-2">Cédula</label>
                        <input type="text" name="cedula" id="cedula" placeholder="Ej: 25555555" autocomplete="off"
                            value="{{ old('cedula') }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('cedula') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('cedula')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-2">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" placeholder="Ej: 04125555555"
                            autocomplete="off" value="{{ old('telefono') }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('telefono') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('telefono')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-4 mb-4">
                    <div>
                        <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">Correo
                            electrónico</label>
                        <input type="email" name="correo" id="correo" placeholder="Ej: don.migajas@hotmail.com"
                            autocomplete="off" value="{{ old('correo') }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('correo') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('correo')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="direccion" class="block text-sm font-semibold text-gray-700 mb-2">Dirección</label>
                        <input type="text" name="direccion" id="direccion" placeholder="Ej: Calle 123, Casa 4"
                            autocomplete="off" value="{{ old('direccion') }}"
                            class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                            @error('direccion') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                            @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                        @error('direccion')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 mb-8">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>

                        <div class="relative" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" name="password" id="password" placeholder="********"
                                class="w-full rounded-lg border px-4 py-2.5 pr-12 text-gray-700 outline-none transition-all
                                @error('password') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">

                            <button type="button" @mousedown="show = true" @mouseup="show = false"
                                @mouseleave="show = false" @touchstart.passive="show = true"
                                @touchend.passive="show = false"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-emerald-600 transition-colors cursor-pointer select-none">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                    :class="show ? 'text-emerald-600' : 'text-gray-500'" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirmar
                            contraseña</label>

                        <div class="relative" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation"
                                id="password_confirmation" placeholder="********"
                                class="w-full rounded-lg border px-4 py-2.5 pr-12 text-gray-700 outline-none transition-all
                                @error('password_confirmation') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                                @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">

                            <button type="button" @mousedown="show = true" @mouseup="show = false"
                                @mouseleave="show = false" @touchstart.passive="show = true"
                                @touchend.passive="show = false"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-500 hover:text-emerald-600 transition-colors cursor-pointer select-none">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                    :class="show ? 'text-emerald-600' : 'text-gray-500'" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>

                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="mb-6">
                    <x-mensaje-instruc color="emerald"
                        mensaje="la contraseña debe tener al menos 8 caracteres y maximo 12" />
                </div>

                <button type="submit"
                    class="w-full bg-emerald-500 text-white py-3 px-4 rounded-lg hover:bg-emerald-600 
                        focus:outline-none focus:ring-4 focus:ring-emerald-200 mb-6 
                        font-bold text-lg shadow-md transition-all duration-300">
                    Registrarse
                </button>
                <div class="text-center text-sm text-gray-600">
                    <p>¿Ya tienes cuenta?
                        <a href="{{ url('/login') }}"
                            class="text-emerald-600 font-semibold hover:underline decoration-2 underline-offset-2">
                            Inicia sesión aquí
                        </a>
                    </p>
                </div>
            </form>
            {{-- FIN DEL FORMULARIO ORIGINAL --}}

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
