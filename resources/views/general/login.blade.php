@extends('general.app')

@section('content')
    <div class="relative flex justify-center items-center min-h-screen bg-gray-50 px-4 sm:px-0 overflow-hidden">

        <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/50 via-white to-teal-50/50 z-0"></div>

        <div
            class="absolute -top-20 -left-20 w-80 h-80 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob z-0">
        </div>
        <div
            class="absolute -bottom-20 -right-20 w-80 h-80 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000 z-0">
        </div>
        <div class="relative z-10 w-full max-w-md bg-white shadow-xl rounded-2xl p-6 md:p-8 border border-gray-100">

            <h4 class="text-center mb-6 text-emerald-600 text-2xl md:text-3xl font-bold tracking-tight">
                Iniciar sesión
            </h4>
            <form method="POST" action="{{ route('storeLogin') }}" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="correo" class="block text-sm font-semibold text-gray-700 mb-2">Correo electrónico</label>
                    <input type="email" name="correo" id="correo" placeholder="juan.el.pro@hotmail.com"
                        autocomplete="off" value="{{ old('correo') }}"
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('correo') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                    @error('correo')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Contraseña</label>
                    <input type="password" name="password" id="password" placeholder="********" autocomplete="off"
                        class="w-full rounded-lg border px-4 py-2.5 text-gray-700 outline-none transition-all
                        @error('password') border-red-500 focus:border-red-500 focus:ring-2 focus:ring-red-200 
                        @else border-gray-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 @enderror">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex w-full flex-row justify-end items-center mb-6 gap-3 sm:gap-0">
                    <a href="{{ route('problem') }}"
                        class="text-sm text-emerald-600 hover:underline hover:text-emerald-700 w-full sm:w-auto text-left sm:text-right font-medium transition-colors">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-500 text-white py-3 px-4 rounded-lg hover:bg-emerald-600 
                           focus:outline-none focus:ring-4 focus:ring-emerald-200 mb-4 
                           font-bold text-lg shadow-md transition-all duration-300">
                    Entrar
                </button>

                <div class="text-center text-sm text-gray-600 mt-6">
                    <p>¿No tienes cuenta?
                        <a href="{{ url('/register') }}"
                            class="text-emerald-600 font-semibold hover:underline decoration-2 underline-offset-2">
                            Regístrate
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: '¡Éxito!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#10b981'
                });
            });
        </script>
    @endif
@endsection
