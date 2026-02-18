<x-dashadmin title="Error">
    <div class="flex flex-col items-center justify-center py-10 text-gray-400">
        <x-mensaje-defoult titulo=" - Error" mensaje=" - {{ session('error') ?? 'Tal parece que algo salio mal' }} - " />
        <x-btn-simple href="{{ url()->previous() }}" type="slate">
            Regresar
        </x-btn-simple>
    </div>
</x-dashadmin>
