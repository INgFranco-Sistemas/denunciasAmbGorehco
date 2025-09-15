@extends('layouts.app')

@section('title', 'Denuncia Registrada - SIRDAH')

<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/confirma.css') }}">


@section('content')
<!-- Modal de Comunicado (mostrado inicialmente) -->
<div class="comunicado-modal" id="comunicadoModal">
    <div class="comunicado-content">
        <div class="comunicado-icon">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
        </div>
        
        <h2 class="comunicado-title">COMUNICADO</h2>
        
        <div class="comunicado-subtitle">Estimado(a) ciudadano(a):</div>
        
        <div class="comunicado-message">
            ¡Su denuncia ha sido registrada con éxito!<br>
            Podrá dar seguimiento a su denuncia a través del siguiente<br>
            código de trámite:
        </div>
        
        <div class="comunicado-codigo">{{ $codigoDenuncia ?? 'N/A' }}</div>
        
        <div class="comunicado-note">
            Recibirá notificaciones sobre el estado de su denuncia<br>
            en el correo electrónico registrado. Mantenga este código<br>
            para futuras consultas.
        </div>
        
        <button class="comunicado-btn" onclick="cerrarComunicado()">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            Conforme
        </button>
    </div>
</div>

<!-- Contenido principal (oculto inicialmente) -->
<div id="contenidoPrincipal" style="display: none;">
    <!-- Header -->
    <header class="bg-emerald-600 shadow-lg mb-1 px-0 py-0 w-full">
        <div class="mx-2 px-4 py-2">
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
            </div>
        </div>
    </header>
    <!-- Main Content -->
    <div class="main-container">
        <div class="confirmation-container">
            <!-- Content -->
            <div class="confirmation-content">
                <!-- Logos -->
                <div class="logos-section">
                    <div class="logo-item">
                        <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-25 h-14">
                    </div>
                    <div class="codigo-section">
                        <div class="codigo-label">Código de trámite:</div>
                        <div class="codigo-value">{{ $codigoDenuncia ?? 'N/A' }}</div>
                    </div>
                    <div class="logo-item">
                        <div class="flex items-center space-x-4">
                            <span class="text-4xl font-bold text-[#3498db]">sirdah</span>
                            <div class="text-black">
                                <div class="text-sm font-medium">Sistema Regional de Denuncias </div>
                                <div class="text-sm font-medium">Ambientales de Huánuco</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Características -->
                <div class="caracteristicas-section">
                    <h3 class="caracteristicas-title">Características de la denuncia</h3>
                    <div class="caracteristicas-grid">
                        <div class="caracteristica-item">
                            <span class="caracteristica-label">Tipo de denuncia:</span>
                            <span class="caracteristica-value">Con identidad</span>
                        </div>
                        <div class="caracteristica-item">
                            <span class="caracteristica-label">Medio de recepción:</span>
                            <span class="caracteristica-value">Virtual</span>
                        </div>
                    </div>
                </div>
                
                <!-- Datos en grid -->
                <div class="datos-grid">
                    <!-- 1. Datos del denunciante -->
                    <div class="datos-item">
                        <div class="datos-title">1.- Datos del denunciante</div>
                        <div class="datos-content">
                            @if(isset($denunciantes) && is_array($denunciantes) && count($denunciantes) > 0)
                                @foreach($denunciantes as $denunciante)
                                    <div class="denunciante-item">
                                        <div class="denunciante-name">
                                            @if(isset($denunciante['tipo']) && $denunciante['tipo'] === 'natural')
                                                {{ strtoupper($denunciante['nombres'] ?? '') }} {{ strtoupper($denunciante['apellido_paterno'] ?? '') }} {{ strtoupper($denunciante['apellido_materno'] ?? '') }}
                                            @else
                                                {{ strtoupper($denunciante['razon_social'] ?? '') }}
                                            @endif
                                        </div>
                                        <div class="denunciante-details">
                                            @if(isset($denunciante['tipo']) && $denunciante['tipo'] === 'natural')
                                                @if(isset($denunciante['dni']))
                                                    DNI: {{ $denunciante['dni'] }}<br>
                                                @endif
                                                @if(isset($denunciante['edad']))
                                                    Edad: {{ $denunciante['edad'] }}<br>
                                                @endif
                                                @if(isset($denunciante['genero']))
                                                    Género: {{ $denunciante['genero'] }}<br>
                                                @endif
                                            @else
                                                @if(isset($denunciante['ruc']))
                                                    RUC: {{ $denunciante['ruc'] }}<br>
                                                @endif
                                                @if(isset($denunciante['representante_legal']))
                                                    Rep. Legal: {{ $denunciante['representante_legal'] }}<br>
                                                @endif
                                            @endif
                                            @if(isset($denunciante['email']))
                                                Email: {{ $denunciante['email'] }}<br>
                                            @endif
                                            @if(isset($denunciante['telefono']))
                                                Teléfono: {{ $denunciante['telefono'] }}
                                            @endif
                                        </div>
                                        @if(isset($denunciante['es_representante']) && $denunciante['es_representante'])
                                            <div class="denunciante-role">Representante</div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <div class="no-data">No se han registrado denunciantes</div>
                            @endif
                        </div>
                    </div>
                    
                   <div class="datos-item">
                            <div class="datos-title">2.- Datos del denunciado</div>
                            <div class="datos-content">
                                {{-- Mejorar la visualización de datos del denunciado para denuncia sin reserva --}}
                                @if(isset($denuncia) && $denuncia->identifico_causante === 'no')
                                    No se identificó al causante
                                @elseif(isset($denuncia) && $denuncia->presuntoResponsable)
                                    @php $responsable = $denuncia->presuntoResponsable; @endphp
                                    
                                    @if($responsable->tipo === 'natural')
                                        <div class="responsable-info">
                                            
                                            {{ trim(($responsable->nombres ?? '') . ' ' . ($responsable->apellido_paterno ?? '') . ' ' . ($responsable->apellido_materno ?? '')) ?: 'No especificado' }}<br>
                                            
                                            @if($responsable->dni)
                                                <strong>DNI:</strong> {{ $responsable->dni }}<br>
                                            @endif
                                            @if($responsable->distrito || $responsable->provincia || $responsable->departamento)
                                                <strong>Ubicación:</strong> 
                                                {{ collect([$responsable->distrito, $responsable->provincia, $responsable->departamento])->filter()->implode(', ') }}<br>
                                            @endif
                                        </div>
                                    @elseif($responsable->tipo === 'juridica')
                                        <div class="responsable-info">
                                            @if($responsable->razon_social)
                                               {{ $responsable->razon_social }}<br>
                                            @endif
                                            
                                            @if($responsable->ruc)
                                                <strong>RUC:</strong> {{ $responsable->ruc }}<br>
                                            @endif
                                        </div>
                                    @else
                                        {{ $denunciadoInfo ?? 'Se identificó al causante' }}
                                    @endif
                                @else
                                    {{ $denunciadoInfo ?? 'Se identificó al causante' }}
                                @endif
                            </div>
                        </div>
                </div>
                
                <!-- 2. Datos de la denuncia (ancho completo) -->
                <div class="datos-grid">
                    <div class="datos-item">
                        <div class="datos-title">3.- Datos de la denuncia</div>
                        <div class="datos-content">
                            <strong>Hechos denunciados</strong>
                            <div class="datos-content large">{{ $problemaDenuncia ?? 'No especificado' }}</div>
                            
                            <strong style="margin-top: 16px; display: block;">¿Dónde ocurre?</strong>
                            @if(isset($ubicaciones) && is_array($ubicaciones) && count($ubicaciones) > 0)
                                @foreach($ubicaciones as $index => $ubicacion)
                                    <div class="ubicacion-item">
                                        <div class="ubicacion-title">Ubicación {{ $index + 1 }}</div>
                                        <div><strong>Dirección:</strong> {{ $ubicacion['direccion'] ?? 'Dirección no especificada' }}</div>
                                        @if(isset($ubicacion['distrito']))
                                            <div class="ubicacion-details">
                                                <strong>Distrito:</strong> {{ $ubicacion['distrito'] }}
                                            </div>
                                        @endif
                                        @if(isset($ubicacion['provincia']))
                                            <div class="ubicacion-details">
                                                <strong>Provincia:</strong> {{ $ubicacion['provincia'] }}
                                            </div>
                                        @endif
                                        @if(isset($ubicacion['departamento']))
                                            <div class="ubicacion-details">
                                                <strong>Departamento:</strong> {{ $ubicacion['departamento'] }}
                                            </div>
                                        @endif
                                        @if(isset($ubicacion['latitud']) && isset($ubicacion['longitud']))
                                            <div class="ubicacion-coords">
                                                <strong>Coordenadas Geográficas:</strong><br>
                                                Latitud: {{ number_format($ubicacion['latitud'], 6) }}°<br>
                                                Longitud: {{ number_format($ubicacion['longitud'], 6) }}°
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <div class="datos-content large">No se registraron ubicaciones</div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- 4. Medios probatorios -->
                    <div class="datos-item">
                        <div class="datos-title">4.- Medios probatorios</div>
                        <div class="datos-content">{{ $mediosProbatoriosInfo ?? 'No especificado' }}</div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="action-controls">
                    <button onclick="descargarPDF()" class="action-btn download">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        Descargar PDF
                    </button>
                    <button onclick="finalizar()" class="action-btn primary">
                        Finalizar
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script>
// FUNCIÓN PRINCIPAL: Cerrar comunicado y mostrar contenido principal
function cerrarComunicado() {
    document.getElementById('comunicadoModal').classList.add('hidden');
    document.getElementById('contenidoPrincipal').style.display = 'block';
}

// FUNCIÓN DE DESCARGA PDF
function descargarPDF() {
    const codigoDenuncia = '{{ $codigoDenuncia ?? "default" }}';
    window.open('{{ route("denuncia_sin_reserva.descargar_pdf", ["codigo" => ":codigoDenuncia"]) }}'.replace(':codigoDenuncia', codigoDenuncia), '_blank');
}

// FUNCIÓN FINALIZAR
function finalizar() {
    window.location.href = '{{ route("home") }}';
}


// LOG DE INICIALIZACIÓN
console.log('Confirmación final sin reserva cargada - Código:', '{{ $codigoDenuncia ?? "N/A" }}');
</script>
@endpush
