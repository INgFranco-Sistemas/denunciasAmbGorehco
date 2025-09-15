@extends('layouts.app')
@section('title', 'Denunciado - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/denunciado.css') }}">
@section('content')
<!-- Header -->
<header class="fixed top-0 left-0 z-50 bg-emerald-600 shadow-lg mb-1 px-0 py-0 w-full">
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
    <div class="nav-icon active">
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
    <div class="nav-icon">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path d="M6 2a2 2 0 00-2 2v16a2 2 0 002 2h9a2 2 0 002-2V9l-5-5H6zm7 1.5L18.5 9H13a1 1 0 01-1-1V3.5z"/>
        </svg>
    </div>
</div>
<!-- Main Content -->
<div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Denunciado</h2>
        <p style="text-align: justify;">En caso hayas identificado al responsable del hecho que deseas denunciar, elige el tipo de persona del presunto responsable e ingresa el número de documento correspondiente.</p>
    </div>
    
    <!-- Content Area -->
    <div class="content-area">
        <div class="form-container">
            <!-- Primera pregunta -->
            <div class="question-section">
                <h2 class="question-title">¿Se identificó quien causa el problema?</h2>
                <div class="radio-group">
                    <div class="radio-option" onclick="selectOption('identifico_causante', 'si')">
                        <div class="radio-input" id="identifico_si"></div>
                        <label class="radio-label">SI</label>
                    </div>
                    <div class="radio-option" onclick="selectOption('identifico_causante', 'no')">
                        <div class="radio-input" id="identifico_no"></div>
                        <label class="radio-label">NO</label>
                    </div>
                </div>
            </div>
            
            <!-- Segunda pregunta (se muestra cuando la primera es SI) -->
            <div class="question-section" id="dniRucSection" style="display: none;">
                <h2 class="question-title">¿Conoce el DNI o RUC del denunciado?</h2>
                <div class="radio-group">
                    <div class="radio-option" onclick="selectOption('conoce_dni_ruc', 'si')">
                        <div class="radio-input" id="dni_ruc_si"></div>
                        <label class="radio-label">SI</label>
                    </div>
                    <div class="radio-option" onclick="selectOption('conoce_dni_ruc', 'no')">
                        <div class="radio-input" id="dni_ruc_no"></div>
                        <label class="radio-label">NO</label>
                    </div>
                </div>
                
                <!-- Dropdown de tipo de persona (se muestra cuando conoce DNI/RUC es SI) -->
                <div class="dropdown-section" id="tipoPersonaSection">
                    <label class="dropdown-label">Tipo de persona</label>
                    <select class="dropdown-select" id="tipoPersona" onchange="updateTipoPersona()">
                        <option value="">Seleccionar</option>
                        <option value="natural">Natural</option>
                        <option value="juridica">Jurídica</option>
                    </select>
                </div>
            </div>
            
            <div class="navigation-controls">
                <a href="{{ route('denuncia_sin_reserva.problema') }}" class="nav-btn secondary">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Regresar
                </a>
                <button onclick="continueToNext()" class="nav-btn primary" id="continueBtn" disabled>
                    Continuar
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let formData = {
    identifico_causante: null,
    conoce_dni_ruc: null,
    tipo_persona: null
};

function selectOption(field, value) {
    formData[field] = value;
    
    //Log para debug
    console.log(`🔄 Campo ${field} actualizado a: ${value}`);
    console.log('📊 Estado actual del formulario:', formData);
    
    // Actualizar UI
    if (field === 'identifico_causante') {
        // Limpiar selecciones anteriores
        document.getElementById('identifico_si').classList.remove('checked');
        document.getElementById('identifico_no').classList.remove('checked');
        
        // Marcar selección actual
        document.getElementById('identifico_' + value).classList.add('checked');
        
        // Mostrar/ocultar segunda pregunta
        const dniRucSection = document.getElementById('dniRucSection');
        if (value === 'si') {
            dniRucSection.style.display = 'block';
        } else {
            dniRucSection.style.display = 'none';
            // Limpiar selecciones de la segunda pregunta
            formData.conoce_dni_ruc = null;
            formData.tipo_persona = null;
            document.getElementById('dni_ruc_si').classList.remove('checked');
            document.getElementById('dni_ruc_no').classList.remove('checked');
            document.getElementById('tipoPersona').value = '';
            document.getElementById('tipoPersonaSection').classList.remove('show');
        }
    } else if (field === 'conoce_dni_ruc') {
        // Limpiar selecciones anteriores
        document.getElementById('dni_ruc_si').classList.remove('checked');
        document.getElementById('dni_ruc_no').classList.remove('checked');
        
        // Marcar selección actual
        document.getElementById('dni_ruc_' + value).classList.add('checked');
        
        // Mostrar/ocultar dropdown de tipo de persona
        const tipoPersonaSection = document.getElementById('tipoPersonaSection');
        if (value === 'si') {
            tipoPersonaSection.classList.add('show');
        } else {
            tipoPersonaSection.classList.remove('show');
            formData.tipo_persona = null;
            document.getElementById('tipoPersona').value = '';
        }
    }
    
    updateContinueButton();
}

function updateTipoPersona() {
    const select = document.getElementById('tipoPersona');
    formData.tipo_persona = select.value || null;
    
    // Log detallado para debug
    console.log('🎯 TIPO DE PERSONA SELECCIONADO:', select.value);
    console.log('📋 Valor guardado en formData:', formData.tipo_persona);
    console.log('📊 Estado completo del formulario:', formData);
    
    updateContinueButton();
}

function updateContinueButton() {
    const continueBtn = document.getElementById('continueBtn');
    
    // Habilitar botón si se ha respondido la primera pregunta
    if (formData.identifico_causante) {
        // Si dijo NO a identificar causante, puede continuar
        if (formData.identifico_causante === 'no') {
            continueBtn.disabled = false;
        }
        // Si dijo SI, debe responder la segunda pregunta
        else if (formData.identifico_causante === 'si' && formData.conoce_dni_ruc) {
            // Si conoce DNI/RUC, debe seleccionar tipo de persona
            if (formData.conoce_dni_ruc === 'si' && formData.tipo_persona) {
                continueBtn.disabled = false;
            }
            // Si no conoce DNI/RUC, puede continuar
            else if (formData.conoce_dni_ruc === 'no') {
                continueBtn.disabled = false;
            }
            else {
                continueBtn.disabled = true;
            }
        }
        else {
            continueBtn.disabled = true;
        }
    } else {
        continueBtn.disabled = true;
    }
    
    console.log('🔘 Botón continuar habilitado:', !continueBtn.disabled);
}

function continueToNext() {
    const continueBtn = document.getElementById('continueBtn');
    continueBtn.disabled = true;
    
    // Log antes de enviar
    console.log('📤 ENVIANDO DATOS DEL DENUNCIADO:', formData);
    console.log('🎯 Tipo de persona que se enviará:', formData.tipo_persona);
    
    // Enviar datos
    fetch('{{ route("denuncia_sin_reserva.denunciado.guardar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        console.log('✅ Respuesta del servidor:', data);
        
        if (data.success) {
            console.log('🚀 Redirigiendo a:', data.next_step);
            window.location.href = data.next_step;
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('❌ Error:', error);
        alert('Error al guardar: ' + error.message);
        continueBtn.disabled = false;
    });
}

// Cargar datos existentes al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando vista denunciado...');
    
    fetch('{{ route("denuncia_sin_reserva.datos") }}', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('📦 Datos cargados:', data);
        
        if (data.success && data.denuncia_data && data.denuncia_data.denunciado) {
            const denunciado = data.denuncia_data.denunciado;
            console.log('👤 Restaurando datos del denunciado:', denunciado);
            
            // Restaurar primera pregunta
            if (denunciado.identifico_causante) {
                selectOption('identifico_causante', denunciado.identifico_causante);
            }
            
            // Restaurar segunda pregunta si aplica
            if (denunciado.conoce_dni_ruc) {
                selectOption('conoce_dni_ruc', denunciado.conoce_dni_ruc);
            }
            
            // Restaurar tipo de persona si aplica
            if (denunciado.tipo_persona) {
                formData.tipo_persona = denunciado.tipo_persona;
                document.getElementById('tipoPersona').value = denunciado.tipo_persona;
                console.log('🎯 Tipo de persona restaurado:', denunciado.tipo_persona);
            }
            
            updateContinueButton();
        }
    })
    .catch(error => {
        console.error('❌ Error cargando datos:', error);
    });
});
</script>
@endpush
