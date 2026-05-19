<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-gradient-to-b from-slate-950 via-blue-950 to-slate-900 text-white shadow-2xl flex flex-col">

        <!-- LOGO -->
        <div class="p-8 border-b border-white/10">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-blue-500 flex items-center justify-center shadow-lg">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-8 h-8 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 19h16M4 5h16M4 12h16"/>

                    </svg>

                </div>

                <div>

                    <h1 class="text-3xl font-extrabold tracking-wide">
                        Clínica
                    </h1>

                    <p class="text-blue-200 text-sm mt-1">
                        Sistema Médico
                    </p>

                </div>

            </div>

        </div>



        <!-- PERFIL -->
        <div class="px-8 py-6 border-b border-white/10">

            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center text-2xl font-bold shadow-lg">

                    {{ substr(auth()->user()->name,0,1) }}

                </div>

                <div>

                    <h2 class="font-bold text-lg">
                        {{ auth()->user()->name }}
                    </h2>

                    <p class="text-green-400 text-sm">
                        Administrador
                    </p>

                </div>

            </div>

        </div>



        <!-- MENÚ -->
        <nav class="flex-1 px-5 py-8 space-y-3">

            <!-- DASHBOARD -->
            <a href="/admin"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-blue-600 transition-all duration-300 group">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-blue-300 group-hover:text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m0-8H5m7 0h7"/>

                </svg>

                <span class="font-semibold text-lg">
                    Dashboard
                </span>

            </a>



            <!-- PACIENTES -->
            <a href="/admin/pacientes"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-blue-600 transition-all duration-300 group">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-blue-300 group-hover:text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 20h5V4H2v16h5m10 0v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6m10 0H7"/>

                </svg>

                <span class="font-semibold text-lg">
                    Pacientes
                </span>

            </a>



            <!-- MÉDICOS -->
            <a href="/admin/medicos"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-blue-600 transition-all duration-300 group">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-blue-300 group-hover:text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/>

                </svg>

                <span class="font-semibold text-lg">
                    Médicos
                </span>

            </a>



            <!-- HORARIOS -->
            <a href="/admin/horarios"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-blue-600 transition-all duration-300 group">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-blue-300 group-hover:text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z"/>

                </svg>

                <span class="font-semibold text-lg">
                    Horarios
                </span>

            </a>



            <!-- CITAS -->
            <a href="#"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-blue-600 transition-all duration-300 group">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-blue-300 group-hover:text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>

                </svg>

                <span class="font-semibold text-lg">
                    Citas
                </span>

            </a>



            <!-- PAGOS -->
            <a href="#"
               class="flex items-center gap-4 px-5 py-4 rounded-2xl hover:bg-blue-600 transition-all duration-300 group">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6 text-blue-300 group-hover:text-white"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 9V7a5 5 0 00-10 0v2m-2 0h14v10H5V9z"/>

                </svg>

                <span class="font-semibold text-lg">
                    Pagos
                </span>

            </a>

        </nav>



        <!-- FOOTER -->
        <div class="p-6 border-t border-white/10 text-center text-sm text-blue-200">

            Clínica Dental © 2026

        </div>

    </aside>



   <!-- CONTENIDO -->
<main class="flex-1 p-10 overflow-y-auto">

    <!-- ALERTA SUCCESS -->
    @if(session('success'))

    <div class="fixed inset-0 flex items-center justify-center z-50 bg-black/30 backdrop-blur-sm">

        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 text-center animate-pulse">

            <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-5">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-10 h-10 text-green-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M5 13l4 4L19 7"/>

                </svg>

            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-3">
                Operación Exitosa
            </h2>

            <p class="text-gray-600">
                {{ session('success') }}
            </p>

        </div>

    </div>

    @endif



    <!-- ALERTA ERROR -->
    @if(session('error'))

    <div class="fixed inset-0 flex items-center justify-center z-50 bg-black/30 backdrop-blur-sm">

        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 text-center">

            <div class="w-20 h-20 mx-auto rounded-full bg-red-100 flex items-center justify-center mb-5">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-10 h-10 text-red-600"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>

                </svg>

            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-3">
                Horario Ocupado
            </h2>

            <p class="text-gray-600">
                {{ session('error') }}
            </p>

        </div>

    </div>

    @endif



    <!-- CONTENIDO DINÁMICO -->
    @yield('contenido')

</main>

</div>

</body>

</html>