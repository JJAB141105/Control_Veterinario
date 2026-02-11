<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    <header class="bg-white shadow-lg">
        @php
            $currentRoute = request()->route()->getName();
            $headerData = match ($currentRoute) {
                'login' => ['text' => 'Login', 'class' => 'text-emerald-500'],
                'register' => ['text' => 'Registro', 'class' => 'text-emerald-500'],
                'home' => ['text' => 'Bienvenido', 'class' => 'text-emerald-500'],
                'problem' => ['text' => 'Ayuda', 'class' => 'text-emerald-500'],
                default => ['text' => 'Cuentas', 'class' => 'text-emerald-500'],
            };
        @endphp
        <nav class="flex flex-col items-center gap-4 p-4 md:grid md:grid-cols-2 md:gap-0">
            <a href="{{ route('home') }}"
                class="text-3xl md:text-4xl px-4 font-bold flex items-center gap-1 cursor-pointer">
                <span class="text-emerald-500">ZOO</span><span class="text-slate-700">CARE</span>
                <span
                    class="{{ $headerData['class'] }} text-sm md:text-lg border-l-2 border-gray-300 pl-2 ml-2 font-medium">{{ $headerData['text'] }}</span>
            </a>
            <div class="flex justify-end">
                <ul class="flex gap-4">
                    <li>
                        <x-btn-simple type="emerald" href="{{ route('login') }}">Iniciar Sesión</x-btn-simple>
                    </li>
                    <li>
                        <x-btn-simple type="sky" href="{{ route('register') }}">Registrarse</x-btn-simple>
                    </li>
                </ul>
            </div>
        </nav>
    </header>


    <main class="flex-grow">
        @yield('content')
    </main>


    <footer class="py-4 bg-emerald-700 text-white">
        <div class="flex flex-col items-center md:grid md:grid-cols-3  w-full">
            <section class="flex flex-col gap-4 p-4 md:pl-12 items-center text-center md:items-start md:text-left">
                <h2 class="text-4xl font-bold">ZOOCARE</h2>
                <P>Centro de salud veyerinario dedicado al cuidado de los animales, brindando servicios de alta calidad
                    y seguridad.</P>
                <ul class="flex items-center gap-4">
                    <li class="h-15 w-15"><a
                            class="fill-current w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-emerald-500 transition hover:-translate-y-1"
                            href="https://api.whatsapp.com/send?phone=5273415930"><svg class="w-8 h-8"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path
                                    d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z" />
                            </svg></a></li>
                    <li class="h-15 w-15 "><a
                            class="fill-current w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-emerald-500 transition hover:-translate-y-1"
                            href="https://www.facebook.com/Centro%20Veterinario%20Zoocare"><svg class="w-8 h-8"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path
                                    d="M576 320C576 178.6 461.4 64 320 64C178.6 64 64 178.6 64 320C64 440 146.7 540.8 258.2 568.5L258.2 398.2L205.4 398.2L205.4 320L258.2 320L258.2 286.3C258.2 199.2 297.6 158.8 383.2 158.8C399.4 158.8 427.4 162 438.9 165.2L438.9 236C432.9 235.4 422.4 235 409.3 235C367.3 235 351.1 250.9 351.1 292.2L351.1 320L434.7 320L420.3 398.2L351 398.2L351 574.1C477.8 558.8 576 450.9 576 320z" />
                            </svg></a></li>
                    <li class="h-15 w-15"><a
                            class="fill-current w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-emerald-500 transition hover:-translate-y-1"
                            href="https://www.instagram.com/centroveterinariozoocare/"><svg class="w-8 h-8"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path
                                    d="M320.3 205C256.8 204.8 205.2 256.2 205 319.7C204.8 383.2 256.2 434.8 319.7 435C383.2 435.2 434.8 383.8 435 320.3C435.2 256.8 383.8 205.2 320.3 205zM319.7 245.4C360.9 245.2 394.4 278.5 394.6 319.7C394.8 360.9 361.5 394.4 320.3 394.6C279.1 394.8 245.6 361.5 245.4 320.3C245.2 279.1 278.5 245.6 319.7 245.4zM413.1 200.3C413.1 185.5 425.1 173.5 439.9 173.5C454.7 173.5 466.7 185.5 466.7 200.3C466.7 215.1 454.7 227.1 439.9 227.1C425.1 227.1 413.1 215.1 413.1 200.3zM542.8 227.5C541.1 191.6 532.9 159.8 506.6 133.6C480.4 107.4 448.6 99.2 412.7 97.4C375.7 95.3 264.8 95.3 227.8 97.4C192 99.1 160.2 107.3 133.9 133.5C107.6 159.7 99.5 191.5 97.7 227.4C95.6 264.4 95.6 375.3 97.7 412.3C99.4 448.2 107.6 480 133.9 506.2C160.2 532.4 191.9 540.6 227.8 542.4C264.8 544.5 375.7 544.5 412.7 542.4C448.6 540.7 480.4 532.5 506.6 506.2C532.8 480 541 448.2 542.8 412.3C544.9 375.3 544.9 264.5 542.8 227.5zM495 452C487.2 471.6 472.1 486.7 452.4 494.6C422.9 506.3 352.9 503.6 320.3 503.6C287.7 503.6 217.6 506.2 188.2 494.6C168.6 486.8 153.5 471.7 145.6 452C133.9 422.5 136.6 352.5 136.6 319.9C136.6 287.3 134 217.2 145.6 187.8C153.4 168.2 168.5 153.1 188.2 145.2C217.7 133.5 287.7 136.2 320.3 136.2C352.9 136.2 423 133.6 452.4 145.2C472 153 487.1 168.1 495 187.8C506.7 217.3 504 287.3 504 319.9C504 352.5 506.7 422.6 495 452z" />
                            </svg></a></li>
                </ul>
            </section>
            <section class="flex flex-col gap-4 p-4 md:pl-12 items-center text-center md:items-start md:text-left">
                <h2 class="text-3xl font-bold">De interés</h2>
                <ul class="flex flex-col gap-1 max-w-xs md:max-w-none">
                    <li>
                        <a href="{{ route('home') }}"
                            class="group flex items-center gap-2 text-white hover:text-emerald-400 transition-all duration-300">
                            <span
                                class="opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 text-emerald-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform duration-300 font-medium">Como
                                registrarme?</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}"
                            class="group flex items-center gap-2 text-white hover:text-emerald-400 transition-all duration-300">
                            <span
                                class="opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 text-emerald-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </span>
                            <span class="group-hover:translate-x-1 transition-transform duration-300 font-medium">Sobre
                                nosotros</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('problem') }}"
                            class="group flex items-center gap-2 text-white hover:text-emerald-400 transition-all duration-300">
                            <span
                                class="opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 text-emerald-500">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="3" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                </svg>
                            </span>
                            <span
                                class="group-hover:translate-x-1 transition-transform duration-300 font-medium">Problemas
                                con mi cuenta</span>
                        </a>
                    </li>
                </ul>
            </section>
            <section class="flex flex-col gap-4 p-4 md:pl-12 items-center text-center md:items-start md:text-left">
                <h2 class="text-3xl font-bold">Contactanos</h2>
                <ul class="flex flex-col gap-3">
                    <li><a class="flex gap-2 items-center" href="#">
                            <svg class="w-7 h-7 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path
                                    d="M128 252.6C128 148.4 214 64 320 64C426 64 512 148.4 512 252.6C512 371.9 391.8 514.9 341.6 569.4C329.8 582.2 310.1 582.2 298.3 569.4C248.1 514.9 127.9 371.9 127.9 252.6zM320 320C355.3 320 384 291.3 384 256C384 220.7 355.3 192 320 192C284.7 192 256 220.7 256 256C256 291.3 284.7 320 320 320z" />
                            </svg>
                            <span>Ubicacion</span>
                        </a></li>
                    <li><a class="flex gap-2 items-center" href="">
                            <svg class="w-7 h-7 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path
                                    d="M216 64C229.3 64 240 74.7 240 88L240 128L400 128L400 88C400 74.7 410.7 64 424 64C437.3 64 448 74.7 448 88L448 128L480 128C515.3 128 544 156.7 544 192L544 480C544 515.3 515.3 544 480 544L160 544C124.7 544 96 515.3 96 480L96 192C96 156.7 124.7 128 160 128L192 128L192 88C192 74.7 202.7 64 216 64zM216 176L160 176C151.2 176 144 183.2 144 192L144 240L496 240L496 192C496 183.2 488.8 176 480 176L216 176zM144 288L144 480C144 488.8 151.2 496 160 496L480 496C488.8 496 496 488.8 496 480L496 288L144 288z" />
                            </svg>
                            <span>Horarios de atencion</span>
                        </a></li>
                    <li>
                        <a href="mailto:info.zoocare.vet@gmail.com" class="flex gap-2 items-center">
                            <svg class="w-7 h-7 fill-current" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 640 640">
                                <path
                                    d="M112 128C85.5 128 64 149.5 64 176C64 191.1 71.1 205.3 83.2 214.4L291.2 370.4C308.3 383.2 331.7 383.2 348.8 370.4L556.8 214.4C568.9 205.3 576 191.1 576 176C576 149.5 554.5 128 528 128L112 128zM64 260L64 448C64 483.3 92.7 512 128 512L512 512C547.3 512 576 483.3 576 448L576 260L377.6 408.8C343.5 434.4 296.5 434.4 262.4 408.8L64 260z" />
                            </svg>
                            <span> info.zoocare.vet@gmail.com</span>
                        </a>
                    </li>
                </ul>
            </section>
        </div>
        <div class="mt-8 pt-4 pb-4 border-t border-emerald-500 text-center text-sm text-emerald-100">
            <p>&copy; {{ date('Y') }} Zoocare. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>

</html>
