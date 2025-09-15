@extends('layouts.app')
@section('title', 'Presunto Responsable - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/presunto-responsable.css') }}">
@section('content')
<!-- Header -->
<header class="fixed top-0 left-0 z-50 bg-emerald-600 mb-1 px-0 py-0 w-full">
    <div class=" mx-2 px-4 py-2">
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
        <h2>Presunto Responsable</h2>
        <p style="text-align: justify;">Ingresa el número de documento del presunto responsable para buscar sus datos en las bases oficiales y completar la información de la denuncia.</p>
    </div>
    
    <!-- Content Area -->
    <div class="content-area">
        <div class="form-container">
            <div class="question-section">
                <h2 class="question-title">Buscar datos del presunto responsable</h2>
                
                <div class="search-container">
                    <div class="input-group">
                        <label class="input-label">Tipo de documento</label>
                        <select class="dropdown-select" id="tipoDocumento">
                            <option value="">Seleccionar</option>
                            <option value="dni">DNI</option>
                            <option value="ruc">RUC</option>
                        </select>
                    </div>
                    
                    <div class="input-group">
                        <label class="input-label">Número de documento</label>
                        <input type="text" class="document-input" id="numeroDocumento" placeholder="Ingrese el número">
                    </div>
                    
                    <button class="search-btn" id="buscarBtn" onclick="buscarPersona()">
                        <div class="loading-spinner" id="loadingSpinner"></div>
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20" id="searchIcon">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                        <span id="searchText">Buscar</span>
                    </button>
                </div>
                
                <div class="error-message" id="errorMessage"></div>
                <div class="success-message" id="successMessage"></div>
                <!-- Mensaje de advertencia -->
                <div class="warning-message" id="warningMessage"></div>
                
                <div class="results-container" id="resultsContainer">
                    <div class="results-header" id="resultsHeader">Datos encontrado del denunciado</div>
                    <div id="resultsContent"></div>
                </div>
            </div>
            
            <div class="navigation-controls">
                <a href="{{ route('denuncia_sin_reserva.denunciado') }}" class="nav-btn secondary">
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
let datosEncontrados = null;
let denunciantesRegistrados = []; //Variable global para almacenar denunciantes

// Generar HTML para persona natural
function generateNaturalPersonHTML(data) {
    console.log('Generando HTML para persona natural:', data);

    let nombresApellidosHTML = '';

   
    if (data.apellido_paterno || data.apellido_materno || data.nombres) {
        // Mostrar nombres y apellidos por separado
        nombresApellidosHTML = `
            ${data.nombres ? `
            <div class="result-item">
                <div class="result-icon">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="result-content">
                    <div class="result-label">Nombres</div>
                    <div class="result-value">${data.nombres}</div>
                </div>
            </div>
            ` : ''}
            ${data.apellido_paterno ? `
            <div class="result-item">
                <div class="result-icon">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="result-content">
                    <div class="result-label">Apellido Paterno</div>
                    <div class="result-value">${data.apellido_paterno}</div>
                </div>
            </div>
            ` : ''}
            ${data.apellido_materno ? `
            <div class="result-item">
                <div class="result-icon">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="result-content">
                    <div class="result-label">Apellido Materno</div>
                    <div class="result-value">${data.apellido_materno}</div>
                </div>
            </div>
            ` : ''}
        `;
    } else if (data.nombre_completo) {
        // Si solo tenemos nombre completo, intentar separar
        const partesNombre = data.nombre_completo.trim().split(/\s+/);
        if (partesNombre.length >= 3) {
            const apellidoPaterno = partesNombre[0];
            const apellidoMaterno = partesNombre[1];
            const nombres = partesNombre.slice(2).join(' ');
            
            nombresApellidosHTML = `
                <div class="result-item">
                    <div class="result-icon">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="result-content">
                        <div class="result-label">Nombres</div>
                        <div class="result-value">${nombres}</div>
                    </div>
                </div>
                <div class="result-item">
                    <div class="result-icon">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="result-content">
                        <div class="result-label">Apellido Paterno</div>
                        <div class="result-value">${apellidoPaterno}</div>
                    </div>
                </div>
                <div class="result-item">
                    <div class="result-icon">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="result-content">
                        <div class="result-label">Apellido Materno</div>
                        <div class="result-value">${apellidoMaterno}</div>
                    </div>
                </div>
            `;
        } else {
            nombresApellidosHTML = `
                <div class="result-item">
                    <div class="result-icon">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="result-content">
                        <div class="result-label">Nombres y Apellidos</div>
                        <div class="result-value">${data.nombre_completo}</div>
                    </div>
                </div>
            `;
        }
    }

    // Mostrar ubicación
    let ubicacionTexto = '';
    if (data.departamento || data.provincia || data.distrito) {
        const partes = [data.departamento, data.provincia, data.distrito].filter(Boolean);
        ubicacionTexto = partes.join(' / ');
    } else {
        ubicacionTexto = 'N/A';
    }

    return `
        <div class="person-type-badge">Persona natural</div>
        <div class="result-item">
            <div class="result-icon">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-6-3a2 2 0 11-4 0 2 2 0 014 0zm-2 4a5 5 0 00-4.546 2.916A5.986 5.986 0 0010 16a5.986 5.986 0 004.546-2.084A5 5 0 0010 11z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="result-content">
                <div class="result-label">DNI</div>
                <div class="result-value">${data.dni || 'N/A'}</div>
            </div>
        </div>
        ${nombresApellidosHTML}
        <div class="result-item">
            <div class="result-icon">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="result-content">
                <div class="result-label">Departamento / Provincia / Distrito</div>
                <div class="result-value">${ubicacionTexto}</div>
            </div>
        </div>
        <div class="result-item">
            <div class="result-icon">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="result-content">
                <div class="result-label">Domicilio</div>
                <div class="result-value">${data.direccion || 'N/A'}</div>
            </div>
        </div>
    `;
}

// FUNCIÓN  Generar HTML para persona jurídica (formato como en la imagen)
function generateJuridicalPersonHTML(data) {
    console.log('Generando HTML para persona jurídica:', data);
    
    // Construir ubicación
    let ubicacionTexto = '';
    if (data.departamento || data.provincia || data.distrito) {
        const partes = [data.departamento, data.provincia, data.distrito].filter(Boolean);
        ubicacionTexto = partes.join(' / ');
    } else {
        ubicacionTexto = 'N/A';
    }

    // Construir representante legal (si existe)
    let representanteHTML = '';
    if (data.representante_legal || data.cargo_representante) {
        const representante = data.representante_legal || 'N/A';
        const cargo = data.cargo_representante || '';
        const representanteCompleto = cargo ? `${representante} / ${cargo}` : representante;
        
        representanteHTML = `
            <div class="result-item">
                <div class="result-icon">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="result-content">
                    <div class="result-label">Representante legal / cargo</div>
                    <div class="result-value">${representanteCompleto}</div>
                </div>
            </div>
        `;
    }

    return `
        <div class="person-type-badge">Persona jurídica</div>
        <div class="result-item">
            <div class="result-icon">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
                </svg>
            </div>
            <div class="result-content">
                <div class="result-label">Razón social</div>
                <div class="result-value">${data.razon_social || 'N/A'}</div>
            </div>
        </div>
        <div class="result-item">
            <div class="result-icon">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
                </svg>
            </div>
            <div class="result-content">
                <div class="result-label">RUC</div>
                <div class="result-value">${data.ruc || 'N/A'}</div>
            </div>
        </div>
        ${representanteHTML}
        <div class="result-item">
            <div class="result-icon">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="result-content">
                <div class="result-label">Departamento / Provincia / Distrito</div>
                <div class="result-value">${ubicacionTexto}</div>
            </div>
        </div>
        
    `;
}

// 🔔 NUEVA FUNCIÓN: Validar si el documento pertenece a un denunciante
function validarDocumentoDenunciante(tipoDocumento, numeroDocumento) {
    console.log('🔍 Validando documento contra denunciantes:', {
        tipo: tipoDocumento,
        numero: numeroDocumento,
        denunciantes: denunciantesRegistrados
    });

    for (let denunciante of denunciantesRegistrados) {
        let documentoDenunciante = '';
        
        // Obtener el documento según el tipo
        if (tipoDocumento === 'dni' && denunciante.dni) {
            documentoDenunciante = denunciante.dni;
        } else if (tipoDocumento === 'ruc' && denunciante.ruc) {
            documentoDenunciante = denunciante.ruc;
        }
        
        // Comparar documentos (convertir a string para comparación segura)
        if (documentoDenunciante && documentoDenunciante.toString() === numeroDocumento.toString()) {
            console.log('⚠️ Documento coincide con denunciante:', denunciante);
            return {
                esCoincidencia: true,
                denunciante: denunciante
            };
        }
    }
    
    console.log('✅ Documento no coincide con ningún denunciante');
    return {
        esCoincidencia: false,
        denunciante: null
    };
}

// 🔔 NUEVA FUNCIÓN: Mostrar mensaje de advertencia
function showWarning(message) {
    const warningDiv = document.getElementById('warningMessage');
    warningDiv.textContent = message;
    warningDiv.style.display = 'block';
}

// 🔔 FUNCIÓN MODIFICADA: buscarPersona con validación
function buscarPersona() {
    const tipoDocumento = document.getElementById('tipoDocumento').value;
    const numeroDocumento = document.getElementById('numeroDocumento').value.trim();
    
    // Validaciones existentes
    if (!tipoDocumento) {
        showError('Debe seleccionar un tipo de documento');
        return;
    }
    
    if (!numeroDocumento) {
        showError('Debe ingresar el número de documento');
        return;
    }
    
    // Validar formato
    if (tipoDocumento === 'dni' && (numeroDocumento.length !== 8 || !/^\d+$/.test(numeroDocumento))) {
        showError('El DNI debe tener exactamente 8 dígitos');
        return;
    }
    
    if (tipoDocumento === 'ruc' && (numeroDocumento.length !== 11 || !/^\d+$/.test(numeroDocumento))) {
        showError('El RUC debe tener exactamente 11 dígitos');
        return;
    }
    
    // 🔔 NUEVA VALIDACIÓN: Verificar si el documento pertenece a un denunciante
    const validacion = validarDocumentoDenunciante(tipoDocumento, numeroDocumento);
    if (validacion.esCoincidencia) {
        const nombreDenunciante = validacion.denunciante.nombre_completo || 
                                 validacion.denunciante.razon_social || 
                                 `${validacion.denunciante.nombres || ''} ${validacion.denunciante.apellido_paterno || ''} ${validacion.denunciante.apellido_materno || ''}`.trim() ||
                                 'Denunciante registrado';
        
        showWarning(`⚠️ El documento ${numeroDocumento} pertenece a "${nombreDenunciante}" quien ya está registrado como denunciante. El presunto responsable no puede ser la misma persona que presenta la denuncia.`);
        hideResults();
        document.getElementById('continueBtn').disabled = true;
        return; // Detener la búsqueda
    }
    
    // Mostrar loading
    showLoading(true);
    hideMessages();
    
    // Realizar búsqueda (código existente)
    fetch('{{ route("buscar_persona") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            tipo_documento: tipoDocumento,
            numero_documento: numeroDocumento
        })
    })
    .then(response => response.json())
    .then(data => {
        showLoading(false);
        
        if (data.success) {
            datosEncontrados = data.data;
            showResults(data.data);
            showSuccess('Datos encontrados exitosamente');
            document.getElementById('continueBtn').disabled = false;
        } else {
            showError(data.message || 'No se encontraron datos');
            hideResults();
            document.getElementById('continueBtn').disabled = true;
        }
    })
    .catch(error => {
        showLoading(false);
        console.error('Error:', error);
        showError('Error al realizar la búsqueda. Intente nuevamente.');
        hideResults();
        document.getElementById('continueBtn').disabled = true;
    });
}

function showResults(data) {
    const resultsContainer = document.getElementById('resultsContainer');
    const resultsContent = document.getElementById('resultsContent');
    
    let html = '';
    if (data.tipo === 'natural') {
        html = generateNaturalPersonHTML(data);
    } else if (data.tipo === 'juridica') {
        html = generateJuridicalPersonHTML(data);
    }
    
    resultsContent.innerHTML = html;
    resultsContainer.classList.add('show');
}

function hideResults() {
    document.getElementById('resultsContainer').classList.remove('show');
}

function showLoading(show) {
    const loadingSpinner = document.getElementById('loadingSpinner');
    const searchIcon = document.getElementById('searchIcon');
    const searchText = document.getElementById('searchText');
    const buscarBtn = document.getElementById('buscarBtn');
    
    if (show) {
        loadingSpinner.style.display = 'block';
        searchIcon.style.display = 'none';
        searchText.textContent = 'Buscando...';
        buscarBtn.disabled = true;
    } else {
        loadingSpinner.style.display = 'none';
        searchIcon.style.display = 'block';
        searchText.textContent = 'Buscar';
        buscarBtn.disabled = false;
    }
}

function showError(message) {
    const errorDiv = document.getElementById('errorMessage');
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

function showSuccess(message) {
    const successDiv = document.getElementById('successMessage');
    successDiv.textContent = message;
    successDiv.style.display = 'block';
}

//  hideMessages para incluir warning
function hideMessages() {
    document.getElementById('errorMessage').style.display = 'none';
    document.getElementById('successMessage').style.display = 'none';
    document.getElementById('warningMessage').style.display = 'none'; 
}

function continueToNext() {
    if (!datosEncontrados) {
        showError('Debe buscar y encontrar datos antes de continuar');
        return;
    }
    
    const continueBtn = document.getElementById('continueBtn');
    continueBtn.disabled = true;
    
    // Guardar datos encontrados
    fetch('{{ route("denuncia_sin_reserva.presunto_responsable.guardar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            datos_encontrados: datosEncontrados,
            tipo_documento: document.getElementById('tipoDocumento').value,
            numero_documento: document.getElementById('numeroDocumento').value
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.next_step;
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error al guardar: ' + error.message);
        continueBtn.disabled = false;
    });
}

// Cargar denunciantes registrados
function cargarDenunciantes() {
    console.log('🔄 Cargando denunciantes registrados...');
    
    fetch('{{ route("denuncia_sin_reserva.obtener_denunciantes") }}', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('📦 Denunciantes cargados:', data);
        if (data.success && data.denunciantes) {
            denunciantesRegistrados = data.denunciantes;
            console.log('✅ Denunciantes almacenados en variable global:', denunciantesRegistrados.length);
        } else {
            console.log('⚠️ No se encontraron denunciantes o respuesta no exitosa');
            denunciantesRegistrados = [];
        }
    })
    .catch(error => {
        console.error('❌ Error cargando denunciantes:', error);
        denunciantesRegistrados = [];
    });
}

// Cargar datos al inicializar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Inicializando página de presunto responsable...');
    
    // Cargar denunciantes al inicializar
    cargarDenunciantes();
    
    // PASO 1: Obtener datos de la sesión
    fetch('{{ route("denuncia_sin_reserva.datos") }}', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        console.log('📡 Respuesta del servidor:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('📦 Datos completos recibidos en DOMContentLoaded:', data);
        
        const tipoDocumentoSelect = document.getElementById('tipoDocumento');
        const numeroInput = document.getElementById('numeroDocumento');
        const continueBtn = document.getElementById('continueBtn');

        const denunciadoData = data.denuncia_data?.denunciado;
        const presuntoResponsableData = data.denuncia_data?.presunto_responsable;

        // Determinar si esta sección debería tener datos basándose en las elecciones previas
        const shouldHaveData = (denunciadoData?.identifico_causante === 'si' && denunciadoData?.conoce_dni_ruc === 'si');

        if (shouldHaveData && presuntoResponsableData) {
            console.log('💾 Datos del presunto responsable en sesión:', presuntoResponsableData);
            
            if (presuntoResponsableData.tipo_documento) {
                tipoDocumentoSelect.value = presuntoResponsableData.tipo_documento;
                console.log('🔄 Tipo de documento restaurado:', presuntoResponsableData.tipo_documento);
            } else {
                console.log('⚠️ tipo_documento no encontrado en responsable.');
            }
            
            if (presuntoResponsableData.numero_documento) {
                numeroInput.value = presuntoResponsableData.numero_documento;
                console.log('🔢 Número de documento restaurado:', presuntoResponsableData.numero_documento);
            } else {
                console.log('⚠️ numero_documento no encontrado en responsable.');
            }

            // Actualizar placeholder basado en el tipo de documento restaurado
            if (tipoDocumentoSelect.value === 'dni') {
                numeroInput.placeholder = 'Ingrese 8 dígitos del DNI';
            } else if (tipoDocumentoSelect.value === 'ruc') {
                numeroInput.placeholder = 'Ingrese 11 dígitos del RUC';
            } else {
                numeroInput.placeholder = 'Ingrese el número';
            }
            
            // Restaurar datosEncontrados y mostrar resultados
            if (presuntoResponsableData.datos_encontrados) {
                datosEncontrados = presuntoResponsableData.datos_encontrados; // Asignar a la variable global
                console.log('✅ datos_encontrados restaurados:', datosEncontrados);
                showResults(datosEncontrados); // Llamar a showResults con los datos restaurados
                continueBtn.disabled = false;
                showSuccess('Datos cargados');
            } else {
                console.log('❌ datos_encontrados no encontrados en responsable.');
                hideResults();
                continueBtn.disabled = true;
            }
        } else {
            console.log('❌ No se encontraron datos del presunto responsable en la sesión o la lógica de navegación no lo permite.');
            // Limpiar campos y ocultar resultados si no hay datos en sesión o las condiciones no se cumplen
            tipoDocumentoSelect.value = '';
            numeroInput.value = '';
            numeroInput.placeholder = 'Ingrese el número';
            hideResults();
            continueBtn.disabled = true;
            datosEncontrados = null; // Limpiar variable global
        }
        
        // Auto-seleccionar tipo de documento basado en la sección 'denunciado'
       
        if (!tipoDocumentoSelect.value && data.success && data.denuncia_data && data.denuncia_data.denunciado) {
            const denunciado = data.denuncia_data.denunciado;
            if (denunciado.tipo_persona) {
                console.log('🔍 Tipo de persona detectado desde denunciado:', denunciado.tipo_persona);
                if (denunciado.tipo_persona === 'natural') {
                    tipoDocumentoSelect.value = 'dni';
                } else if (denunciado.tipo_persona === 'juridica') {
                    tipoDocumentoSelect.value = 'ruc';
                }
                // Disparar evento change para actualizar el placeholder si es necesario
                tipoDocumentoSelect.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    })
    .catch(error => {
        console.error('❌ Error cargando datos en DOMContentLoaded:', error);
        // Asegurar que los campos se limpien y los resultados se oculten en caso de error
        document.getElementById('tipoDocumento').value = '';
        document.getElementById('numeroDocumento').value = '';
        document.getElementById('numeroDocumento').placeholder = 'Ingrese el número';
        hideResults();
        document.getElementById('continueBtn').disabled = true;
        datosEncontrados = null;
    });
    
    // Event listeners para validación en tiempo real
    document.getElementById('numeroDocumento').addEventListener('input', function() {
        hideMessages();
        hideResults();
        document.getElementById('continueBtn').disabled = true;
        datosEncontrados = null;
    });
    
    document.getElementById('tipoDocumento').addEventListener('change', function() {
        console.log('🔄 Tipo de documento cambiado a:', this.value);
        hideMessages();
        hideResults();
        document.getElementById('continueBtn').disabled = true;
        datosEncontrados = null;
        
        // Limpiar número de documento al cambiar tipo
        document.getElementById('numeroDocumento').value = '';
        
        // Actualizar placeholder según el tipo
        const numeroInput = document.getElementById('numeroDocumento');
        if (this.value === 'dni') {
            numeroInput.placeholder = 'Ingrese 8 dígitos del DNI';
        } else if (this.value === 'ruc') {
            numeroInput.placeholder = 'Ingrese 11 dígitos del RUC';
        } else {
            numeroInput.placeholder = 'Ingrese el número';
        }
    });
    
    // Permitir búsqueda con Enter
    document.getElementById('numeroDocumento').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            buscarPersona();
        }
    });
});
</script>
@endpush
