@extends('general.app')

@section('content')
    <div class="flex justify-center items-center min-h-screen bg-gray-100 px-4 sm:px-0">

        <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6 md:p-8">

            <h4 class="text-center mb-6 text-emerald-600 text-2xl md:text-3xl font-semibold">
                Iniciar sesión
            </h4>

            <form method="POST" action="{{ route('storeLogin') }}">
                @csrf

                <div class="mb-4">
                    <x-lable-text label="Correo electrónico" for="correo" placeholder="juan.el.pro@hotmail.com" type="email"
                        name="correo" id="correo" class="emerald"
                        pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" required="true" />
                    @error('correo')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <x-lable-text label="Contraseña" for="password" placeholder="********" type="password" name="password"
                        id="password" class="emerald" required="true" pattern=".{8,}" />
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-3 sm:gap-0">
                    <label class="flex items-center text-sm text-gray-600 w-full sm:w-auto">
                        <input type="checkbox"
                            class="h-4 w-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-400">
                        <span class="ml-2">Recuérdame</span>
                    </label>

                    <a href="#!"
                        class="text-sm text-emerald-600 hover:underline w-full sm:w-auto text-left sm:text-right">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-600 text-white py-3 px-4 rounded-md hover:bg-emerald-500 
                           focus:outline-none focus:ring-2 focus:ring-emerald-400 mb-4 font-semibold transition-colors shadow-md">
                    Entrar
                </button>

                <div class="text-center text-sm text-gray-600 mt-4">
                    <p>¿No tienes cuenta?
                        <a href="{{ url('/register') }}" class="text-emerald-600 hover:underline font-medium">
                            Regístrate
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection
