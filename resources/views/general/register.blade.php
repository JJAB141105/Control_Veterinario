@extends('general.app')

@section('content')
    <div class="flex justify-center items-center min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-3xl bg-white shadow-xl rounded-2xl p-6 md:p-10">

            <h4 class="text-center mb-8 text-emerald-600 text-2xl md:text-3xl font-bold tracking-tight">
                Crear cuenta en ZooCare
            </h4>

            <form method="POST" action="{{ route('owner.store') }}">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 mb-4">

                    <div>
                        <x-lable-text label="Nombre" for="nombre" placeholder="Ej: Juan" type="text" name="nombre"
                            id="nombre" class="emerald" required="true" pattern="[A-Za-z]+"
                            value="{{ old('nombre') }}" />
                    </div>

                    <div>
                        <x-lable-text label="Apellido" for="apellido" placeholder="Ej: Gabriel" type="text"
                            name="apellido" id="apellido" pattern="[A-Za-z]+" class="emerald" required="true"
                            value="{{ old('apellido') }}" />
                    </div>

                    <div>
                        <x-lable-text label="Cédula" for="cedula" placeholder="Ej: 25555555" type="text" name="cedula"
                            id="cedula" class="emerald" required="true" pattern="[0-9]{7,8}"
                            value="{{ old('cedula') }}" />
                        @error('cedula')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-lable-text label="Teléfono" for="telefono" placeholder="Ej: 04125555555" type="text"
                            name="telefono" id="telefono" class="emerald" required="true" pattern="[0-9]{11}"
                            value="{{ old('telefono') }}" />
                        @error('telefono')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-4 mb-4">
                    <div>
                        <x-lable-text label="Correo electrónico" for="correo" placeholder="Ej: don.migajas@hotmail.com"
                            type="email" name="correo" id="correo" class="emerald" required="true"
                            pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" value="{{ old('correo') }}" />
                        @error('correo')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-lable-text label="Dirección" for="direccion" placeholder="Ej: Calle 123, Casa 4" type="text"
                            name="direccion" id="direccion" class="emerald" required="true"
                            value="{{ old('direccion') }}" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4 mb-8">
                    <div>
                        <x-lable-text label="Contraseña" for="password" placeholder="Min. 8 caracteres" type="password"
                            name="password" id="password" class="emerald" required="true" pattern=".{8,}" />
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <x-lable-text label="Confirmar contraseña" for="password_confirmation"
                            placeholder="Repite la contraseña" type="password" name="password_confirmation"
                            id="password_confirmation" class="emerald" required="true" />
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-600 text-white py-3 px-4 rounded-lg hover:bg-emerald-500 
                        focus:outline-none focus:ring-4 focus:ring-emerald-200 mb-6 
                        font-bold text-lg shadow-md transition-all duration-300 transform hover:-translate-y-0.5">
                    Registrarse e ingresar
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
        </div>
    </div>
@endsection
