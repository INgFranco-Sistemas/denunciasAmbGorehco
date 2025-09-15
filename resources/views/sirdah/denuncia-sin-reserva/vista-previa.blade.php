@extends('layouts.app')
@section('title', 'Vista Previa de la Denuncia - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/previa.css') }}">

@section('content')
<!-- Header -->
<header class="fixed top-0 left-0  z-50 bg-emerald-600 mb-1 px-0 py-0 w-full">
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
<!-- iconos de navegacion -->
<div class="nav-bar pt-20">
    <div class="nav-icon">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
        </svg>
    </div>
      <!-- icono de navegacion denunciante-->
  <div class="nav-icon ">
      <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24">
  <path d="M12 12c2.2 0 4-1.8 4-4s-1.8-4-4-4-4 1.8-4 4 1.8 4 4 4zm0 2c-2.7 0-8 1.4-8 4v2h16v-2c0-2.6-5.3-4-8-4zm7-12h-2v4h2V2zm-2 6h2v2h-2V8z"/>
  </svg>
  </div>
    <!-- icono de navegacion ubicacion-->
    <div class="nav-icon "> 
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
        </svg>
    </div>
     <!-- icono de navegacion problemas-->
    <div class="nav-icon ">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 25 25">
            <path fill-rule="evenodd" d="M12 2a10 10 0 00-7.07 17.07A10 10 0 0012 22a10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" clip-rule="evenodd"/>
        </svg>
    </div>
     <!-- icono de navegacion presunto responsable-->
    <div class="nav-icon ">
        <svg width="30" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4S8 5.79 8 8s1.79 4 4 4zm0 2c-3.33 0-10 1.67-10 5v1h20v-1c0-3.33-6.67-5-10-5z" clip-rule="evenodd"/>
        </svg>
    </div>
     <!-- icono de navegacion archivo-->
    <div class="nav-icon ">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
            <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4l2 2h6a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
        </svg>
    </div>
      <!-- icono de navegacion denuncia-->
    <div class="nav-icon active">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path d="M6 2a2 2 0 00-2 2v16a2 2 0 002 2h9a2 2 0 002-2V9l-5-5H6zm7 1.5L18.5 9H13a1 1 0 01-1-1V3.5z"/>
        </svg>
    </div>
</div>

<!-- Contenido principal -->
<div class="main-container">
    <div class="preview-container">
        <!-- Warning header -->
        <div class="preview-header">
            <svg class="warning-icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div class="preview-warning">
                Por favor, revise los datos ingresados de su denuncia. Si estos son correctos elija la opción "Registrar denuncia", caso contrario, elija la opción "Editar denuncia" para realizar correcciones.
            </div>
        </div>
        
        <!-- Contenido -->
        <div class="preview-content">
            <h1 class="preview-title">Vista previa de la denuncia</h1>
            
            <!-- Sección de logos -->
            <div class="logos-section">
                <div class="logo-item">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo Huánuco" class="h-12">
                </div>
                
                <div class="codigo-section">
                    <div class="codigo-label">Código de trámite:</div>
                    <div class="codigo-value">-</div>
                </div>
                
                <div class="logo-item">
                    <!-- SIRDAH -->
                <div class="flex items-center space-x-4">
                <span class="text-4xl font-bold text-[#3498db]">sirdah</span>
                    
                    <div class="text-black">
                        <div class="text-sm font-medium">Sistema Regional de Denuncias </div>
                        <div class="text-sm font-medium">Ambientales de Huánuco</div>
                    </div>
                </div>
                </div>
            </div>
            
            <!-- Características de la denuncia -->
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
            
            <!-- Grid de datos principales -->
            <div class="datos-grid">
                <!-- 1. Datos del denunciante -->
                <div class="datos-item">
                    <div class="datos-title">1.- Datos del denunciante</div>
                    <div class="datos-content">
                        @if(empty($denunciantes))
                            <div class="no-data">No se han registrado denunciantes</div>
                        @else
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
                                        @else
                                            @if(isset($denunciante['ruc']))
                                                RUC: {{ $denunciante['ruc'] }}<br>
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
                        @endif
                    </div>
                </div>
                
                <!-- 2. Datos del denunciado -->
                <div class="datos-item">
                    <div class="datos-title">2.- Datos del denunciado</div>
                    <div class="datos-content">
                        @php
                            // Obtener datos de sesión correctamente
                            $denunciadoSession = Session::get('denuncia_sin_reserva.denunciado', []);
                            $describaDenunciadoSession = Session::get('denuncia_sin_reserva.describa_denunciado', []);
                            $presuntoResponsableSession = Session::get('denuncia_sin_reserva.presunto_responsable', []);
                            
                            $identificoCausante = $denunciadoSession['identifico_causante'] ?? null;
                            $conoceDniRuc = $denunciadoSession['conoce_dni_ruc'] ?? null;
                            
                            // Datos encontrados via API
                            $datosEncontrados = $presuntoResponsableSession['datos_encontrados'] ?? null;
                        @endphp
                        @if($identificoCausante === 'si')
                            @if($conoceDniRuc === 'si' && $datosEncontrados)
                                {{-- Mostrar datos encontrados via API --}}
                                <div class="datos-encontrados">

                                    <div class="datos-content-box">
                                        <div class="datos-name">
                                            @if(isset($datosEncontrados['tipo']) && $datosEncontrados['tipo'] === 'natural')
                                                {{ strtoupper($datosEncontrados['nombres'] ?? '') }} {{ strtoupper($datosEncontrados['apellido_paterno'] ?? '') }} {{ strtoupper($datosEncontrados['apellido_materno'] ?? '') }}
                                            @elseif(isset($datosEncontrados['tipo']) && $datosEncontrados['tipo'] === 'juridica')
                                                {{ strtoupper($datosEncontrados['razon_social'] ?? 'N/A') }}
                                            @else
                                                {{ strtoupper($datosEncontrados['nombre_completo'] ?? 'Datos encontrados') }}
                                            @endif
                                        </div>
                                        <div class="datos-details">
                                            @if(isset($datosEncontrados['tipo']) && $datosEncontrados['tipo'] === 'natural')
                                                @if(isset($datosEncontrados['dni']))
                                                    DNI: {{ $datosEncontrados['dni'] }}<br>
                                                @endif
                                            @elseif(isset($datosEncontrados['tipo']) && $datosEncontrados['tipo'] === 'juridica')
                                                @if(isset($datosEncontrados['ruc']))
                                                    RUC: {{ $datosEncontrados['ruc'] }}<br>
                                                @endif
                                                @if(isset($datosEncontrados['representante_legal']))
                                                    Representante: {{ $datosEncontrados['representante_legal'] }}<br>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @elseif($conoceDniRuc === 'no' && !empty($describaDenunciadoSession))
                                {{-- Mostrar datos ingresados manualmente --}}
                                <div class="datos-encontrados">                                   
                                            {{ strtoupper($describaDenunciadoSession['nombres'] ?? 'Sin nombre especificado') }}
                                </div>
                            @else
                                <div class="no-data">Se identificó al causante pero no se completaron los datos específicos</div>
                            @endif
                        @else
                            <div class="no-data">No se identificó al causante</div>
                        @endif
                    </div>
                </div>
                
                <!-- 3. Datos de la denuncia -->
                <div class="datos-item">
                    <div class="datos-title">3.- Datos de la denuncia</div>
                    <div class="datos-content">
                        <strong>Hechos denunciados</strong>
                        <div class="datos-content large">
                            {{ $problemaData['descripcion_problema'] ?? 'No especificado' }}
                        </div>
                        
                        <strong style="margin-top: 16px; display: block;">¿Dónde ocurrió?</strong>
                        @if(!empty($ubicaciones))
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
                            <div class="no-data">No se registraron ubicaciones</div>
                        @endif
                    </div>
                </div>
                
                <!-- 4. Medios probatorios -->
                <div class="datos-item">
                    <div class="datos-title">4.- Medios probatorios</div>
                    <div class="datos-content">
                        @if(isset($mediosData['cuenta_medios_probatorios']))
                            @if($mediosData['cuenta_medios_probatorios'] === 'no')
                                No se subió medios probatorios
                            @else
                                @if(isset($mediosData['archivos']) && count($mediosData['archivos']) > 0)
                                    Tiene medios probatorios ({{ count($mediosData['archivos']) }} archivo(s))
                                @elseif(isset($mediosData['total_archivos']) && $mediosData['total_archivos'] > 0)
                                    Tiene medios probatorios ({{ $mediosData['total_archivos'] }} archivo(s))
                                @else
                                    Sí cuenta con medios probatorios
                                @endif
                            @endif
                        @else
                            No especificado
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Botones de navegación -->
            <div class="navigation-controls">
                <a href="{{ route('denuncia_sin_reserva.medios_probatorios') }}" class="nav-btn secondary">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                    </svg>
                    Editar denuncia
                </a>
                <button onclick="enviarDenuncia()" class="nav-btn primary" id="enviarBtn">
                    <div class="loading" id="loadingSpinner"></div>
                    <span id="enviarText">Registrar denuncia</span>
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación -->
<div class="confirmation-modal" id="confirmationModal">
    <div class="confirmation-modal-content">
        <svg class="confirmation-modal-icon" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <h3 class="confirmation-modal-title">¿Se encuentra conforme con todos los datos indicados en la presente denuncia?</h3>
        
        <div class="confirmation-modal-actions">
            <button class="confirmation-modal-btn secondary" onclick="cerrarConfirmacionModal()">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                </svg>
                Nueva revisión
            </button>
            <button class="confirmation-modal-btn primary" onclick="confirmarEnvioFinal()">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
                Conforme
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function mostrarConfirmacionModal() {
    document.getElementById('confirmationModal').classList.add('show');
}

function cerrarConfirmacionModal() {
    document.getElementById('confirmationModal').classList.remove('show');
}

function enviarDenuncia() {
    // Cuando se hace clic en "Registrar denuncia", mostrar el modal de confirmación
    mostrarConfirmacionModal();
}

function confirmarEnvioFinal() {
    // Cerrar el modal de confirmación
    cerrarConfirmacionModal();

    const enviarBtn = document.getElementById('enviarBtn');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const enviarText = document.getElementById('enviarText');
    
    // Mostrar loading
    enviarBtn.disabled = true;
    loadingSpinner.classList.add('show');
    enviarText.textContent = '';
    
    fetch('{{ route("denuncia_sin_reserva.enviar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mostrar éxito
            loadingSpinner.classList.remove('show');
            enviarText.textContent = 'Registrado exitosamente';
            
            // Redirigir usando la URL proporcionada por el servidor
            window.location.href = data.redirect_url;
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al registrar la denuncia: ' + error.message);
        
        // Restaurar botón
        enviarBtn.disabled = false;
        loadingSpinner.classList.remove('show');
        enviarText.textContent = 'Registrar denuncia';
    });
}

// Añadir un event listener para cerrar el modal con la tecla Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (document.getElementById('confirmationModal').classList.contains('show')) {
            cerrarConfirmacionModal();
        }
    }
});

// Debug para verificar datos en consola
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔍 Verificando datos de sesión para vista previa...');
    
    // Verificar todos los datos de sesión
    fetch('{{ route("denuncia_sin_reserva.datos") }}', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Datos completos de sesión:', data);
        
        if (data.success && data.denuncia_data) {
            console.log(' Datos del denunciado:', data.denuncia_data.denunciado);
            console.log(' Datos de describa denunciado:', data.denuncia_data.describa_denunciado);
            console.log(' Datos del presunto responsable:', data.denuncia_data.presunto_responsable);
        }
    })
    .catch(error => {
        console.error(' Error obteniendo datos de sesión:', error);
    });
});
</script>
@endpush
