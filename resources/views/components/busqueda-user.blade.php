@props([
    'id' => 'LableSearch',
])
<div class="w-full mb-2">
    <form action="{{ route('user') }}" method="GET" class="flex gap-2">

        <div class="transition-all duration-300 flex gap-2">
            <x-lable-text label="Buscar un usuario" name="search" value="{{ request('search') }}" id="search"
                placeholder="Nombre, apellido o correo" class="slate" id="{{ $id }}" type="text" />
        </div>
        <div class="flex gap-2 items-end">
            <x-btn-simple id="{{ $id }}" type="slate">
                Filtrar
            </x-btn-simple>
        </div>
    </form>
</div>
