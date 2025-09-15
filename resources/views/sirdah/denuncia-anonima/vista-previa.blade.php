@extends('layouts.app')
@section('title', 'Vista Previa de la Denuncia - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-anonima/vista-previa.css') }}">

@section('content')
<!-- Header -->
<header class="fixed top-0 left-0 z-50 bg-emerald-600 mb-1 px-0 py-0 w-full">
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
    <div class="nav-icon">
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

<!-- Main Content -->
<div class="main-container">
    <div class="preview-container">
        <!-- Warning Header -->
        <div class="preview-header">
            <svg class="warning-icon" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div class="preview-warning">
                Por favor, revise los datos ingresados de su denuncia. Si estos son correctos elija la opción "Registrar denuncia", caso contrario, elija la opción "Editar denuncia" para realizar correcciones.
            </div>
        </div>
        
        <!-- Content -->
        <div class="preview-content">
            <h1 class="preview-title">Vista previa de la denuncia</h1>
            <!-- Logos -->
            <div class="logos-section">
                <div class="logo-item">
                    <!-- logo de del GOREHCO Huanuco -->
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="w-25 h-14">
                </div>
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
            
            <!-- Características -->
            <div class="caracteristicas-section">
                <h3 class="caracteristicas-title">Características de la denuncia</h3>
                <div class="caracteristicas-grid">
                    <div class="caracteristica-item">
                        <span class="caracteristica-label">Tipo de denuncia:</span>
                        <span class="caracteristica-value">Anónima</span>
                    </div>
                    <div class="caracteristica-item">
                        <span class="caracteristica-label">Medio de recepción:</span>
                        <span class="caracteristica-value">Virtual</span>
                    </div>
                </div>
            </div>
            
            <!-- Datos en grid -->
            <div class="datos-section">
                <div class="datos-grid">
                    <!-- 1. Datos del denunciante -->
                    <div class="datos-item">
                        <div class="datos-title">1.- Datos del denunciante</div>
                        <div class="datos-content">Anónimo</div>
                    </div>
                    
                    <!-- 2. Datos del denunciado -->
                    <div class="datos-item">
                        <div class="datos-title">2.- Datos del denunciado</div>
                        <div class="datos-content">
                            @if(isset($denunciaData['denunciado']))
                                @if(isset($denunciaData['denunciado']['identifico_causante']) && $denunciaData['denunciado']['identifico_causante'] === 'si')
                                    @if(isset($denunciaData['presunto_responsable']['datos_encontrados']))
                                        {{ $denunciaData['presunto_responsable']['datos_encontrados']['nombre_completo'] ?? $denunciaData['presunto_responsable']['datos_encontrados']['razon_social'] ?? 'Datos del responsable' }}
                                    @elseif(isset($denunciaData['describa_denunciado']['nombres']))
                                        {{ $denunciaData['describa_denunciado']['nombres'] }}
                                    @else
                                        Se identificó al causante
                                    @endif
                                @else
                                    No se identificó al causante
                                @endif
                            @else
                                No especificado
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 3. Datos de la denuncia (ancho completo) -->
            <div class="datos-section">
                <div class="datos-grid">
                <div class="datos-item">
                    <div class="datos-title">3.- Datos de la denuncia</div>
                    <div class="datos-content">
                        <strong>Hechos denunciados</strong>
                        <div class="datos-content large">
                            {{ isset($denunciaData['problema_ambiental']['descripcion_problema']) ? $denunciaData['problema_ambiental']['descripcion_problema'] : 'No especificado' }}
                        </div>
                        
                        <strong style="margin-top: 16px; display: block;">¿Dónde ocurre?</strong>
                        @if(isset($ubicaciones) && is_array($ubicaciones) && count($ubicaciones) > 0)
                            @foreach($ubicaciones as $index => $ubicacion)
                                <div class="datos-content large" style="margin-bottom: 12px;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                                        <strong>Ubicación {{ $index + 1 }}</strong>
                                        
                                    </div>
                                    
                                    <div style="margin-bottom: 8px;">
                                        <strong>Dirección:</strong> {{ isset($ubicacion['direccion']) ? $ubicacion['direccion'] : 'Dirección no especificada' }}
                                    </div>
                                    
                                    @if(isset($ubicacion['distrito']) || isset($ubicacion['provincia']) || isset($ubicacion['departamento']))
                                        <div class="ubicacion-details">
                                            @if(isset($ubicacion['distrito']) && $ubicacion['distrito'])
                                                <div><strong>Distrito:</strong> {{ $ubicacion['distrito'] }}</div>
                                            @endif
                                            @if(isset($ubicacion['provincia']) && $ubicacion['provincia'])
                                                <div><strong>Provincia:</strong> {{ $ubicacion['provincia'] }}</div>
                                            @endif
                                            @if(isset($ubicacion['departamento']) && $ubicacion['departamento'])
                                                <div><strong>Departamento:</strong> {{ $ubicacion['departamento'] }}</div>
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <div class="ubicacion-coords">
                                        <strong>Coordenadas Geográficas:</strong><br>
                                        Latitud: {{ isset($ubicacion['latitud']) ? number_format($ubicacion['latitud'], 6) : '0.000000' }}°<br>
                                        Longitud: {{ isset($ubicacion['longitud']) ? number_format($ubicacion['longitud'], 6) : '0.000000' }}°
                                        
                                        @if(isset($ubicacion['latitud']) && isset($ubicacion['longitud']))
                                            @php
                                                $lat = floatval($ubicacion['latitud']);
                                                $lng = floatval($ubicacion['longitud']);
                                                $este = 279461 + (($lng + 77.0428) * 111320 * cos(($lat * pi()) / 180));
                                                $norte = 8668512 + (($lat + 12.0464) * 110540);
                                            @endphp
                                           
                                        @endif
                                    </div>
                                    
                                    @if(isset($ubicacion['timestamp']))
                                      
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
                    <div class="datos-content">
                        @if(isset($denunciaData['medios_probatorios']))
                            @if(isset($denunciaData['medios_probatorios']['cuenta_medios_probatorios']) && $denunciaData['medios_probatorios']['cuenta_medios_probatorios'] === 'si')
                                @if(isset($denunciaData['medios_probatorios']['archivos']) && count($denunciaData['medios_probatorios']['archivos']) > 0)
                                    Tiene medios probatorios ({{ count($denunciaData['medios_probatorios']['archivos']) }} archivo(s))
                                @else
                                    Tiene medios probatorios
                                @endif
                            @else
                                No se subió medios probatorios
                            @endif
                        @else
                            No especificado
                        @endif
                    </div>

                </div>
            </div>
             <div class="navigation-controls">
                <button onclick="editarDenuncia()" class="nav-btn secondary">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                    </svg>
                    Editar denuncia
                </button>
                <button onclick="mostrarModalConfirmacion()" class="nav-btn primary" id="registrarBtn">
                    Registrar denuncia
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!--  Modal de Confirmación -->
<div class="confirmation-modal" id="confirmationModal">
    <div class="confirmation-modal-content">
        <svg class="confirmation-modal-icon" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        
        <div class="confirmation-modal-title">
            ¿Se encuentra conforme con todos los datos indicados en la presente denuncia?
        </div>
        
        <div class="confirmation-modal-actions">
            <button class="confirmation-modal-btn secondary" onclick="nuevaRevision()">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                </svg>
                Nueva revisión
            </button>
            <button class="confirmation-modal-btn primary" onclick="confirmarRegistro()">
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
function editarDenuncia() {
    window.location.href = '{{ route("denuncia_anonima.medios_probatorios") }}';
}

// Mostrar modal de confirmación
function mostrarModalConfirmacion() {
    document.getElementById('confirmationModal').classList.add('show');
}

//Cerrar modal y volver a revisar
function nuevaRevision() {
    document.getElementById('confirmationModal').classList.remove('show');
}

//Confirmar y proceder con el registro
function confirmarRegistro() {
    // Cerrar modal
    document.getElementById('confirmationModal').classList.remove('show');
    
    // Deshabilitar botón para evitar doble envío
    const registrarBtn = document.getElementById('registrarBtn');
    registrarBtn.disabled = true;
    registrarBtn.innerHTML = `
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" class="animate-spin">
            <path d="M4 2a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V4a2 2 0 00-2-2H4z"/>
        </svg>
        Procesando...
    `;
    
    // Enviar denuncia final
    fetch('{{ route("denuncia_anonima.enviar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            confirmar_envio: true
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect_url;
        } else {
            alert('Error al registrar la denuncia: ' + (data.message || 'Error desconocido'));
            restaurarBotonRegistrar();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al registrar la denuncia: ' + error.message);
        restaurarBotonRegistrar();
    });
}

function restaurarBotonRegistrar() {
    const registrarBtn = document.getElementById('registrarBtn');
    registrarBtn.disabled = false;
    registrarBtn.innerHTML = `
        Registrar denuncia
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
        </svg>
    `;
}

// Cerrar modal al hacer click fuera del contenido
document.getElementById('confirmationModal').addEventListener('click', function(e) {
    if (e.target === this) {
        nuevaRevision();
    }
});

// Cerrar modal con tecla Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        nuevaRevision();
    }
});
</script>
@endpush
