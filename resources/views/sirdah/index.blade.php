@extends('layouts.app')

@section('content')
    <div class="min-h-screen  ">
        <!-- Header -->
        <header class="bg-emerald-600  mb-1 px-2 py-1 ">
            <div class="mx-2 px-4 py-1">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-8">
                        <!-- logo de del GOREHCO Huanuco -->
                        <div class="flex items-center space-x-4">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-25 h-14">
                        </div>
                        <div class="h-12 w-px bg-white opacity-50"></div>
                        <!-- SIRDAH -->
                        <div class="flex items-center space-x-4">
                            <span class="text-4xl font-bold text-white">sirdah</span>
                            <div class="text-white">
                                <div class="text-sm font-medium">Sistema Regional de Denuncias </div>
                                <div class="text-sm font-medium">Ambientales de Huánuco</div>
                            </div>
                        </div>
                    </div>
                    <!-- boton loggin-->
                    <div class="flex items-center">
                        @auth
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-2 bg-emerald-600 text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-emerald-700 transition duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A10.978 10.978 0 0112 15c2.21 0 4.267.64 5.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Panel Admin
                            </a>
                        @else
                            <a href="{{ route('admin.login') }}"
                                class="flex items-center gap-2 bg-white text-emerald-600 px-5 py-2 rounded-full text-sm font-semibold hover:bg-emerald-100 transition duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A10.978 10.978 0 0112 15c2.21 0 4.267.64 5.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Iniciar Sesión
                            </a>
                        @endauth
                    </div>

                </div>
            </div>
        </header>
        <!-- Main Content -->
        <main class="max-w-6xl mx-auto">
            <!-- Title Section -->
            <div class="bg-gray-50 rounded-2xl p-2 mb-6">
                <div class="text-center mb-12">
                    <h1 class="text-2xl md:text-4xl font-bold text-gray-800 mb-2">
                        Sistema Regional de Denuncias Ambientales de Huánuco
                    </h1>
                    <h1 class="text-2xl md:text-4xl font-bold text-gray-800 ">
                        (SIRDAH)
                    </h1>
                    <p class="text-lg text-black-600 max-w-4xl mx-auto leading-relaxed "
                        style="font-family: 'Poppins', sans-serif;">
                        Presenta tu denuncia ambiental, eligiendo una de las opciones. En la opción "Consulta de denuncias"
                        podrás conocer el estado de tu denuncia ambiental.
                    </p>
                </div>

                <!-- Cards Section -->
                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Denuncia Anónima -->
                    <div class="card-container">
                        <a href="{{ route('denuncia_anonima.ubicacion') }}" class="block">
                            <div class="card hover:border-emerald-500">
                                <div class="card-header">
                                    <h3 class="card-title text-emerald-800">DENUNCIA ANÓNIMA</h3>
                                    <div class="card-icon text-emerald-600">
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <div class="card-description bg-gray-50">
                            <p>
                                Si seleccionas registrar tu denuncia de forma anónima, no te solicitaremos tus datos
                                personales y no se te comunicarán las acciones reportadas por las entidades competentes; sin
                                perjuicio del seguimiento que puedas hacer a través de la opción "Consulta de Denuncias".
                            </p>
                        </div>
                    </div>

                    <!-- Denuncia Sin Reserva -->
                    <div class="card-container">
                        <a href="{{ route('denuncia_sin_reserva.denunciante') }}" class="block">
                            <div class="card hover:border-emerald-500">
                                <div class="card-header">
                                    <h3 class="card-title text-emerald-800">DENUNCIA SIN RESERVA DE IDENTIDAD</h3>
                                    <div class="card-icon text-emerald-600">
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <div class="card-description bg-gray-50">
                            <p>
                                Si seleccionas registrar tu denuncia sin reserva de identidad, te solicitaremos tus datos
                                personales y se te comunicarán las acciones reportadas por las entidades competentes y el
                                procedimiento de gestión de la denuncia ambiental realizado por el Sinada.
                            </p>
                        </div>
                    </div>

                    <!-- Consulta de Denuncias -->
                    <div class="card-container">
                        <a href="{{ route('consulta_denuncias') }}" class="block">
                            <div class="card hover:border-emerald-500">
                                <div class="card-header">
                                    <h3 class="card-title text-emerald-800">CONSULTA DE DENUNCIAS</h3>
                                    <div class="card-icon text-emerald-600">
                                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <div class="card-description bg-gray-50 ">
                            <p>
                                Realiza el seguimiento de tu denuncia.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
