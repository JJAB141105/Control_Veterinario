<x-dashadmin>
    <div>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($species as $especie)
                    @if ($especie->id != 50)
                        <tr>
                            <td>{{ $especie->nombre }}</td>
                            <td>lol
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>



        <form action="#" method="POST">
            @csrf
            <input type="text" name="nombre" autocomplete="off" placeholder="Nombre de la especie">
            <button type="submit">Agregar</button>
        </form>
    </div>
</x-dashadmin>
