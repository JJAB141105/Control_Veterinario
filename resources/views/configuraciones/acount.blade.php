<x-dashowner>
    <div class="flex items-center px-8 py-4 mb-6">
        <div>
            <p class="text-xl">Cuenta</p>
            <p class="text-gray-600 text-base">Se a iniciado sesion como: <span
                    class="font-bold">{{ Auth::guard('owner')->user()->correo }}</span></p>
        </div>
    </div>
    <h1 class="px-8">Configuraciones</h1>
    <div class="flex w-full h-full p-4 gap-4">
        <div class="w-1/2 bg-blue-500 text-center items-center justify-center">
            <div class="flex items-center justify-center w-full">
                <p>Informacion de la cuenta</p>
            </div>
            <ul class="text-center">
                <li>
                    <p>Nombre: {{ Auth::guard('owner')->user()->nombre }}</p>
                </li>
                <li>
                    <p>Apellido: {{ Auth::guard('owner')->user()->apellido }}</p>
                </li>
                <li>
                    <p>Cedula: {{ Auth::guard('owner')->user()->cedula }}</p>
                </li>
                <li>
                    <p>Telefono: {{ Auth::guard('owner')->user()->telefono }}</p>
                </li>
                <li>
                    <p>Correo: {{ Auth::guard('owner')->user()->correo }}</p>
                </li>
                <li>
                    <p>Direccion: {{ Auth::guard('owner')->user()->direccion }}</p>
                </li>
                <li>
                    <p>mascotas registradas: {{ $mascotas->count() }}</p>
                </li>

            </ul>
            <x-btn-simple type="emerald">Editar</x-btn-simple>
            <x-btn-simple type="red">Eliminar Cuenta</x-btn-simple>
        </div>
        <div class="flex w-1/2 bg-green-500">
            <ul>
                <li>
                    <x-btn-simple>Editar</x-btn-simple>
                </li>
                <li>
                    <x-btn-simple>Editar</x-btn-simple>
                </li>
                <li>
                    <x-btn-simple>Editar</x-btn-simple>
                </li>
                <li>
                    <x-btn-simple>Editar</x-btn-simple>
                </li>
                <li>
                    <x-btn-simple>Editar</x-btn-simple>
                </li>
            </ul>
        </div>

    </div>
</x-dashowner>
