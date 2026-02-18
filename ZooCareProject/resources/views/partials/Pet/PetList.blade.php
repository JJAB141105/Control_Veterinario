@foreach ($mascotas as $mascota)
    @php
        $esOwner = Auth::guard('owner')->check();
        $esAdmin = Auth::guard('web')->check();
        $canView = $esOwner || $esAdmin;
        $href = '#';
        if ($esOwner) {
            $href = route('petMore', $mascota->id);
        } elseif ($esAdmin) {
            $href = route('user.petMore', $mascota->id);
        }
    @endphp

    <{{ $canView ? 'a' : 'div' }} @if ($canView) href="{{ $href }}" @endif
        class="border-2 rounded-xl p-3 flex items-center gap-3 transition-all duration-200 relative {{ $canView ? 'cursor-pointer hover:border-teal-400 hover:shadow-md' : 'cursor-default border-gray-100 opacity-80' }}">

        <div class="h-10 w-10 rounded-full flex items-center justify-center {{ $mascota->color_class }}">
            <i class="fa-solid fa-{{ $mascota->icon_class }}"></i>
        </div>

        <div class="flex-1">
            <p class="font-bold text-sm text-gray-800">
                {{ $mascota->nombre }}
            </p>
            <p class="text-xs text-gray-500">
                {{ $mascota->especie->nombre }}
            </p>
        </div>

        @if ($canView)
            <div class="text-teal-500">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </div>
        @endif
        </{{ $canView ? 'a' : 'div' }}>
@endforeach

@if ($mascotas instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="mt-4">
        {{ $mascotas->links('vendor.pagination.pagination') }}
    </div>
@endif
