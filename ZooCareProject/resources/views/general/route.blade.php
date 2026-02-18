@extends('general.app')

@extends('layouts.app') {{-- Asumiendo que así se llama tu layout --}}

@section('title', 'Sobre Nosotros | Zoocare')

@section('content')

    {{-- Encabezado Simple de la Página --}}
    <div class="bg-slate-800 py-12">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-2">Sobre Nosotros</h1>
            <p class="text-emerald-400 text-lg font-medium">Conoce la misión detrás de Zoocare</p>
        </div>
    </div>

    {{-- APARTADO 1: ¿Qué es Zoocare? (Diseño: Texto + Ilustración SVG) --}}
    <section class="py-16 bg-white overflow-hidden">
        <div class="container mx-auto px-6 flex flex-col lg:flex-row items-center gap-12">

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
                    Nacimos como una solución digital para modernizar clínicas y consultorios, ofreciendo un entorno seguro
                    y accesible donde la información médica de las mascotas está siempre disponible, organizada y protegida.
                </p>
            </div>

            <div class="lg:w-1/2 flex justify-center">
                <div
                    class="relative w-full max-w-md aspect-video bg-emerald-50 rounded-2xl flex items-center justify-center border-2 border-emerald-100 shadow-lg">
                    <div
                        class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,white,rgba(255,255,255,0.6))] rounded-2xl">
                    </div>
                    <svg class="w-32 h-32 text-emerald-500 relative z-10" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z" />
                    </svg>
                    <div class="absolute bottom-4 right-4 bg-white p-3 rounded-lg shadow-md flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-xs font-bold text-slate-600">Sistema Activo</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- APARTADO 2: ¿Para qué sirve Zoocare? (Diseño: Fondo de color + Tarjetas Iconográficas) --}}
    <section class="py-16 bg-emerald-50">
        <div class="container mx-auto px-6 text-center">

            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">¿Para qué sirve Zoocare?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto mb-12 text-lg">
                Nuestro objetivo principal es optimizar el flujo de trabajo veterinario y mejorar la calidad de vida de los
                pacientes.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-emerald-100">
                    <div
                        class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 text-emerald-600">
                        <i class="fa-solid fa-clock text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Optimización de Tiempo</h3>
                    <p class="text-gray-600">Automatiza tareas repetitivas como el agendamiento y recordatorios, permitiendo
                        que los veterinarios se enfoquen en curar.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-emerald-100">
                    <div
                        class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 text-emerald-600">
                        <i class="fa-solid fa-heart-pulse text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Historial Unificado</h3>
                    <p class="text-gray-600">Centraliza vacunas, cirugías y tratamientos en un expediente digital único,
                        accesible y seguro.</p>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm hover:shadow-md transition-shadow border border-emerald-100">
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

    {{-- APARTADO 3: ¿Qué puedo hacer en esta página? (Diseño: Lista de características detallada) --}}
    <section class="py-16 bg-white">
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
                        <p class="text-gray-600">Reserva, reprograma o cancela citas veterinarias en tiempo real según la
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
                        <p class="text-gray-600">Accede a las recetas electrónicas generadas tras cada consulta, evitando la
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
                        <p class="text-gray-600">Visualiza la evolución de enfermedades o recuperaciones post-quirúrgicas
                            con bitácoras actualizadas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- APARTADO 4: ¿Cómo puedo registrarme? (Diseño: Steps Timeline / Call to Action) --}}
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
                        <div class="flex items-center gap-4 p-4 bg-white rounded-lg shadow-sm border border-emerald-100/50">
                            <span
                                class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm shrink-0">1</span>
                            <span class="text-slate-700 font-medium">Haz clic en el botón "Registrarse" en el menú
                                superior.</span>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-white rounded-lg shadow-sm border border-emerald-100/50">
                            <span
                                class="flex items-center justify-center w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 font-bold text-sm shrink-0">2</span>
                            <span class="text-slate-700 font-medium">Completa el formulario con tus datos básicos (Nombre,
                                Correo).</span>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-white rounded-lg shadow-sm border border-emerald-100/50">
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
                        class="w-full sm:w-auto px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-md transition-all transform hover:-translate-y-1">
                        Crear mi cuenta Zoocare
                    </a>
                    <p class="text-xs text-gray-400 mt-4">Al registrarte aceptas nuestros términos y condiciones.</p>
                </div>

            </div>
        </div>
    </section>

@endsection
