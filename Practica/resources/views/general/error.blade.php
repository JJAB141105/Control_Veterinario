<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ha ocurrido un error</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 text-slate-600 antialiased">

    <div class="min-h-screen flex flex-col items-center justify-center p-4">

        <div
            class="bg-white w-full max-w-md rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8 text-center relative overflow-hidden">

            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-red-400 to-rose-400"></div>

            <div class="mb-6 inline-flex items-center justify-center w-14 h-14 rounded-full bg-red-50 text-red-500">
                <i class="fa-solid fa-circle-exclamation text-2xl"></i>
            </div>

            <div class="mb-6">
                <x-mensaje-defoult titulo="¡Ups!"
                    mensaje="{{ session('error') ?? 'Parece que hubo un problema inesperado.' }}" />
            </div>

            <div class="flex justify-center">
                <x-btn-simple href="{{ url()->previous() }}" type="slate">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Regresar
                </x-btn-simple>
            </div>

        </div>

        <p class="mt-6 text-xs text-gray-400 font-medium">
            Zoocare System &copy; {{ date('Y') }}
        </p>

    </div>

</body>

</html>
