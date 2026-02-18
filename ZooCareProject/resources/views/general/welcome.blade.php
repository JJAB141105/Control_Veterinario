@extends('general.app')

@section('content')
    <main class="flex-grow">

        <section class="relative bg-white overflow-hidden">
            <div
                class="container mx-auto px-6 py-16 md:py-24 text-center lg:text-left flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-slate-800 leading-tight mb-6">
                        El cuidado que tu mascota <span class="text-emerald-500">merece</span>.
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 max-w-lg mx-auto lg:mx-0">
                        Zoocare es la plataforma integral para gestionar la salud de tus animales.
                        Desde citas médicas hasta el seguimiento de tratamientos, todo en un solo lugar.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="{{ route('register') }}"
                            class="px-8 py-3 bg-emerald-600 text-white font-bold rounded-lg shadow-md hover:bg-emerald-500 transition">
                            Comenzar ahora
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2
                            mt-12 lg:mt-0 flex justify-center">
                    <div
                        class="relative w-72 h-72 md:w-96 md:h-96 bg-emerald-100 rounded-full flex items-center justify-center">
                        <div
                            class="absolute w-60 h-60 md:w-80 md:h-80 bg-emerald-200 rounded-full opacity-50 animate-pulse">
                        </div>
                        <svg class="w-32 h-32 md:w-40 md:h-40 text-emerald-600 fill-current"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path
                                d="M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7 .9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-16 bg-white overflow-hidden">
            <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2 md:flex justify-center md:block hidden">
                    <div
                        class="relative w-full max-w-md aspect-video bg-emerald-50 rounded-2xl flex items-center justify-center border-2 border-emerald-100 shadow-lg">
                        <div
                            class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,white,rgba(255,255,255,0.6))] rounded-2xl">
                        </div>
                        <svg class="w-32 h-32 text-emerald-500 relative z-10" xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                        </svg>
                        <div class="absolute bottom-4 right-4 bg-white p-3 rounded-lg shadow-md flex items-center gap-2">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-xs font-bold text-slate-600">Sistema Activo</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 animate-fade-in-left">
                    <span class="text-emerald-600 font-bold tracking-wider uppercase text-sm">Nuestra Identidad</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-6">
                        ¿Qué es <span class="text-emerald-600">Zoocare</span>?
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        Zoocare es mucho más que un simple software; es una <strong>plataforma integral de gestión
                            veterinaria</strong> diseñada para cerrar la brecha entre la tecnología y el cuidado animal.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Nacimos como una solución digital para modernizar clínicas y consultorios, ofreciendo un entorno
                        seguro
                        y accesible donde la información médica de las mascotas está siempre disponible, organizada y
                        protegida.
                    </p>
                </div>
            </div>
        </section>
        <section class="py-16 bg-emerald-50">
            <div class="container mx-auto px-6 text-center">

                <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">¿Para qué sirve Zoocare?</h2>
                <p class="text-gray-600 max-w-2xl mx-auto mb-12 text-lg">
                    Nuestro objetivo principal es optimizar el flujo de trabajo veterinario y mejorar la calidad de vida de
                    los
                    pacientes.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div
                        class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-emerald-100">
                        <div
                            class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 text-emerald-600">
                            <i class="fa-solid fa-clock text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">Optimización de Tiempo</h3>
                        <p class="text-gray-600">Automatiza tareas repetitivas como el agendamiento y recordatorios,
                            permitiendo
                            que los veterinarios se enfoquen en curar.</p>
                    </div>
                    <div
                        class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-emerald-100">
                        <div
                            class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 text-emerald-600">
                            <i class="fa-solid fa-heart-pulse text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">Historial Unificado</h3>
                        <p class="text-gray-600">Centraliza vacunas, cirugías y tratamientos en un expediente digital único,
                            accesible y seguro.</p>
                    </div>
                    <div
                        class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-emerald-100">
                        <div
                            class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 text-emerald-600">
                            <i class="fa-solid fa-shield-cat text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">Control de Tratamientos</h3>
                        <p class="text-gray-600">Garantiza el cumplimiento de los tratamientos médicos mediante recetas
                            digitales y seguimiento detallado.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-white" id="servicios">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">¿Qué puedo hacer en esta página?</h2>
                    <div class="h-1 w-20 bg-emerald-500 mx-auto rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 gap-y-8">
                    <div class="flex gap-4 items-start">
                        <div
                            class="shrink-0 w-10 h-10 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold">
                            1
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">Gestionar Citas Médicas</h3>
                            <p class="text-gray-600">Reserva, reprograma o cancela citas veterinarias en tiempo real según
                                la
                                disponibilidad de los especialistas.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="shrink-0 w-10 h-10 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold">
                            2
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">Control de Récipes Médicos</h3>
                            <p class="text-gray-600">Accede a las recetas electrónicas generadas tras cada consulta,
                                evitando la
                                pérdida de papeles importantes.</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="shrink-0 w-10 h-10 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold">
                            3
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">Registro de Mascotas</h3>
                            <p class="text-gray-600">Crea perfiles individuales para cada una de tus mascotas con sus datos
                                biológicos (raza, edad, peso).</p>
                        </div>
                    </div>

                    <div class="flex gap-4 items-start">
                        <div
                            class="shrink-0 w-10 h-10 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold">
                            4
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">Seguimiento de Tratamientos</h3>
                            <p class="text-gray-600">Visualiza la evolución de enfermedades o recuperaciones
                                post-quirúrgicas
                                con bitácoras actualizadas.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-16 bg-slate-50 border-t border-slate-200">
            <div class="container mx-auto px-6">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-12">

                    <div class="lg:w-1/2">
                        <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-6">¿Cómo puedo registrarme?</h2>
                        <p class="text-gray-600 text-lg mb-8">
                            Unirse a Zoocare es rápido, gratuito y seguro. Sigue estos sencillos pasos para empezar a cuidar
                            mejor a tus mascotas hoy mismo.
                        </p>

                        <div class="space-y-6">
                            <div
                                class="flex items-center gap-4 p-4 bg-white rounded-lg shadow-sm border border-emerald-100/50">
                                <span
                                    class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm shrink-0">1</span>
                                <span class="text-slate-700 font-medium">Haz clic en el botón "Registrarse" en el menú
                                    superior.</span>
                            </div>
                            <div
                                class="flex items-center gap-4 p-4 bg-white rounded-lg shadow-sm border border-emerald-100/50">
                                <span
                                    class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm shrink-0">2</span>
                                <span class="text-slate-700 font-medium">Completa el formulario con tus datos básicos
                                    (Nombre,
                                    Correo).</span>
                            </div>
                            <div
                                class="flex items-center gap-4 p-4 bg-white rounded-lg shadow-sm border border-emerald-100/50">
                                <span
                                    class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm shrink-0">3</span>
                                <span class="text-slate-700 font-medium">Verifica tu cuenta y registra a tu primera
                                    mascota.</span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="lg:w-1/2 flex flex-col items-center justify-center text-center bg-white p-10 rounded-2xl shadow-lg border border-slate-100">
                        <div class="mb-6 bg-emerald-100 p-4 rounded-full">
                            <i class="fa-solid fa-user-plus text-4xl text-emerald-600"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-2">¡Empieza Ahora!</h3>
                        <p class="text-gray-500 mb-6">No te tomará más de 2 minutos.</p>

                        <a href="{{ route('register') }}"
                            class="w-full sm:w-auto px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-md transition-all">
                            Crear mi cuenta Zoocare
                        </a>
                    </div>

                </div>
            </div>
        </section>


    </main>
@endsection
