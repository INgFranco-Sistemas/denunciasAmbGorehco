@extends('layouts.app')

@section('title', 'Medios Probatorios - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/medios.css') }}">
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
    <div class="nav-icon active">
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
<div class="main-container" id="questionView">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Medios probatorios</h2>
        <p style="text-align: justify;">Si cuentas con medios probatorios, puedes ingresar uno o más de acuerdo al tipo de archivo. En caso de que elijas la opción "Otros", es necesario especificar qué tipo de medio probatorio estás presentando.</p>
    </div>
    
    <!-- Content Area -->
    <div class="content-area">
        <div class="question-section">
            <h2 class="question-title">¿Cuenta con medios probatorios?</h2>
            <div class="radio-group">
                <div class="radio-option" onclick="selectOption('si')" id="option-si">
                    <div class="radio-input" id="medios_si"></div>
                    <label class="radio-label">Sí cuento con medios probatorios</label>
                </div>
                <div class="radio-option" onclick="selectOption('no')" id="option-no">
                    <div class="radio-input" id="medios_no"></div>
                    <label class="radio-label">No cuento con medios probatorios</label>
                </div>
            </div>
            
            <div class="navigation-controls">
                <a href="{{ route('denuncia_sin_reserva.presunto_responsable') }}" class="nav-btn secondary">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Regresar
                </a>
                <button onclick="continueFromQuestion()" class="nav-btn primary" id="questionContinueBtn" disabled>
                    Continuar
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Interfaz principal de medios probatorios (oculta inicialmente) -->
<div class="main-container" id="uploadView" style="display: none;">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Medios probatorios</h2>
        <p style="text-align: justify;">Si cuentas con medios probatorios, puedes ingresar uno o más de acuerdo al tipo de archivo. En caso de que elijas la opción "Otros", es necesario especificar qué tipo de medio probatorio estás presentando.</p>
    </div>
    
    <!-- Content Area -->
    <div class="content-area">
        <!-- Form Section -->
        <div class="form-section">
            <h1 class="form-title">Medios probatorios</h1>
            <p class="form-subtitle">Registre los medios probatorios que sustenten su denuncia</p>
            
            <form id="mediosForm">
                <div class="form-group">
                    <label for="tipoArchivo" class="form-label">
                        Tipo de archivo <span class="required">*</span>
                    </label>
                    <select id="tipoArchivo" name="tipo_archivo" class="form-select" required onchange="updateFileExtensions()">
                        <option value="">--Seleccione--</option>
                        <option value="imagen">Imagen</option>
                        <option value="documento">Documento</option>
                        <option value="video">Video</option>
                        <option value="audio">Audio</option>
                        <option value="otros">Otros</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        Documento <span class="required">*</span>
                    </label>
                    <div class="file-input-container">
                        <label for="fileInput" class="file-input-button">Seleccionar archivo</label>
                        <span class="file-status" id="fileStatus">Ningún archivo seleccionado</span>
                        <input type="file" id="fileInput" class="file-input" onchange="handleFileSelect()" accept="">
                        <div class="file-info" id="fileInfo">
                            Tamaño Máximo Permitido: 2000 MB<br>
                            Extensión(es) Permitida(s): <span id="allowedExtensions">Seleccione un tipo de archivo</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="nombreDocumento" class="form-label">
                        Nombre documento <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="nombreDocumento" 
                        name="nombre_documento" 
                        class="form-input" 
                        placeholder="Ingrese el nombre del documento"
                        required
                    />
                    <button type="button" onclick="loadFile()" class="load-button" id="loadButton" disabled>
                        Cargar
                    </button>
                    
                    <div class="load-instruction">
                        Para completar la carga del archivo, presione el botón "Cargar".
                    </div>
                </div>
                
                <div class="required-note">
                    Campos obligatorios <span class="required">*</span>
                </div>
                
                {{-- El botón "Agregar" ha sido eliminado ya que la lógica de carga y adición a la lista se maneja directamente en la función loadFile() --}}
            </form>
            
            <div class="navigation-controls">
                <button onclick="backToQuestion()" class="nav-btn secondary">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                    </svg>
                    Regresar
                </button>
                <button onclick="finalizarMedios()" class="nav-btn primary">
                    Continuar
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Upload Section -->
        <div class="upload-section">
            <h3 class="upload-section-title">
                Registro de medios probatorios 
                <span class="file-counter" id="fileCounter">0</span>
            </h3>
            <div class="files-list" id="filesList">
                <div class="upload-section-info">No se han cargado medios probatorios aún</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedOption = null;
let uploadedFiles = [];
let currentFile = null;
let fileLoaded = false;

const fileExtensions = {
    imagen: '.png,.jpg,.jpeg,.gif,.bmp,.webp',
    documento: '.pdf,.doc,.docx,.xls,.xlsx,.txt',
    video: '.mp4,.avi,.mov,.wmv,.flv,.webm',
    audio: '.mp3,.wav,.aac,.ogg,.m4a',
    otros: '.zip,.rar,.7z'
};

// Modificar la función selectOption para limpiar archivos cuando se selecciona "no"
function selectOption(option) {
    selectedOption = option;
    
    // Limpiar selecciones anteriores
    document.getElementById('medios_si').classList.remove('checked');
    document.getElementById('medios_no').classList.remove('checked');
    document.getElementById('option-si').classList.remove('selected');
    document.getElementById('option-no').classList.remove('selected');
    
    // Marcar selección actual
    document.getElementById('medios_' + option).classList.add('checked');
    document.getElementById('option-' + option).classList.add('selected');
    
    // Si selecciona "no", limpiar archivos existentes
    if (option === 'no') {
        limpiarMediosProbatorios();
    }
    
    // Habilitar botón continuar
    document.getElementById('questionContinueBtn').disabled = false;
}
// NUEVA FUNCIÓN: Limpiar todos los medios probatorios
function limpiarMediosProbatorios() {
    if (uploadedFiles.length === 0) {
        console.log('No hay archivos para limpiar');
        return;
    }
    
    console.log(`Limpiando ${uploadedFiles.length} archivos de medios probatorios...`);
    
    // Crear una copia de la lista para iterar
    const archivosAEliminar = [...uploadedFiles];
    
    // Eliminar cada archivo de la sesión
    const promesasEliminacion = archivosAEliminar.map(archivo => {
        if (archivo.cargado_en_sesion) {
            return eliminarArchivoDeSession(archivo.id);
        } else {
            return Promise.resolve();
        }
    });
    
    // Esperar a que se eliminen todos los archivos
    Promise.all(promesasEliminacion)
        .then(() => {
            // Limpiar la lista local
            uploadedFiles = [];
            updateFilesList();
            console.log('✅ Todos los medios probatorios han sido limpiados');
        })
        .catch(error => {
            console.error('❌ Error limpiando algunos archivos:', error);
            // Aún así, limpiar la lista local
            uploadedFiles = [];
            updateFilesList();
        });
}

// NUEVA FUNCIÓN: Eliminar archivo de sesión (versión promisificada)
function eliminarArchivoDeSession(fileId) {
    return new Promise((resolve, reject) => {
        const currentUrl = window.location.href;
        const isAnonima = currentUrl.includes('denuncia-anonima');
        const deleteUrl = isAnonima ? 
            '{{ route("denuncia_anonima.medios_probatorios.eliminar_archivo") }}' : 
            '{{ route("denuncia_sin_reserva.medios_probatorios.eliminar_archivo") }}';
        
        fetch(deleteUrl, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                archivo_id: fileId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log(`Archivo ${fileId} eliminado de sesión`);
                resolve(data);
            } else {
                throw new Error(data.message || 'Error al eliminar archivo');
            }
        })
        .catch(error => {
            console.error(`Error eliminando archivo ${fileId}:`, error);
            reject(error);
        });
    });
}

function continueFromQuestion() {
    if (!selectedOption) {
        alert('Debe seleccionar una opción');
        return;
    }
    
    if (selectedOption === 'no') {
        // Si no tiene medios probatorios, guardar y continuar directamente
        saveAndContinue();
    } else {
        // Si tiene medios probatorios, mostrar la interfaz de upload
        document.getElementById('questionView').style.display = 'none';
        document.getElementById('uploadView').style.display = 'flex';
    }
}

function backToQuestion() {
    document.getElementById('uploadView').style.display = 'none';
    document.getElementById('questionView').style.display = 'flex';
}

function updateFileExtensions() {
    const tipoArchivo = document.getElementById('tipoArchivo').value;
    const fileInput = document.getElementById('fileInput');
    const allowedExtensions = document.getElementById('allowedExtensions');
    
    if (tipoArchivo && fileExtensions[tipoArchivo]) {
        fileInput.accept = fileExtensions[tipoArchivo];
        allowedExtensions.textContent = fileExtensions[tipoArchivo];
    } else {
        fileInput.accept = '';
        allowedExtensions.textContent = 'Seleccione un tipo de archivo';
    }
    
    // Limpiar archivo seleccionado si cambia el tipo
    resetFileSelection();
}

function handleFileSelect() {
    const fileInput = document.getElementById('fileInput');
    const fileStatus = document.getElementById('fileStatus');
    const loadButton = document.getElementById('loadButton');
    
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        
        // Validar tamaño (2GB = 2000MB)
        if (file.size > 2000 * 1024 * 1024) {
            alert('El archivo es muy grande. Máximo 2000MB.');
            resetFileSelection();
            return;
        }
        
        // Validar extensión
        const tipoArchivo = document.getElementById('tipoArchivo').value;
        if (!tipoArchivo) {
            alert('Primero seleccione un tipo de archivo');
            resetFileSelection();
            return;
        }
        
        const allowedExts = fileExtensions[tipoArchivo].split(',');
        const fileExt = '.' + file.name.split('.').pop().toLowerCase();
        
        if (!allowedExts.includes(fileExt)) {
            alert(`Tipo de archivo no permitido. Extensiones permitidas: ${fileExtensions[tipoArchivo]}`);
            resetFileSelection();
            return;
        }
        
        currentFile = file;
        fileStatus.textContent = file.name;
        loadButton.disabled = false;
        loadButton.classList.add('active');
        fileLoaded = false;
        
        updateAddButton();
    } else {
        resetFileSelection();
    }
}

function resetFileSelection() {
    const fileInput = document.getElementById('fileInput');
    const fileStatus = document.getElementById('fileStatus');
    const loadButton = document.getElementById('loadButton');
    
    fileInput.value = '';
    fileStatus.textContent = 'Ningún archivo seleccionado';
    loadButton.disabled = true;
    loadButton.classList.remove('active');
    currentFile = null;
    fileLoaded = false;
    
    updateAddButton();
}

// Reemplazar la función loadFile() existente
function loadFile() {
    if (!currentFile) {
        alert('No hay archivo seleccionado');
        return;
    }
    
    const tipoArchivo = document.getElementById('tipoArchivo').value;
    const nombreDocumento = document.getElementById('nombreDocumento').value.trim();
    
    if (!tipoArchivo) {
        alert('Seleccione un tipo de archivo');
        return;
    }
    
    if (!nombreDocumento) {
        alert('Ingrese el nombre del documento');
        return;
    }
    
    // Mostrar indicador de carga
    const loadButton = document.getElementById('loadButton');
    loadButton.textContent = 'Cargando...';
    loadButton.disabled = true;
    
    // Crear FormData para enviar el archivo
    const formData = new FormData();
    formData.append('archivo', currentFile);
    formData.append('tipo_archivo', tipoArchivo);
    formData.append('nombre_documento', nombreDocumento);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Determinar la ruta según el tipo de denuncia
    const currentUrl = window.location.href;
    const isAnonima = currentUrl.includes('denuncia-anonima');
    const uploadUrl = isAnonima ? 
        '{{ route("denuncia_anonima.medios_probatorios.cargar_archivo") }}' : 
        '{{ route("denuncia_sin_reserva.medios_probatorios.cargar_archivo") }}';
    
    // Enviar archivo al servidor
    fetch(uploadUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Archivo cargado exitosamente
            fileLoaded = true;
            loadButton.textContent = 'Cargado ✓';
            loadButton.style.background = '#059669';
            
            // Agregar a la lista de archivos cargados
            uploadedFiles.push({
                id: data.archivo_data.id,
                tipo: data.archivo_data.tipo,
                nombre: data.archivo_data.nombre,
                archivo: data.archivo_data.archivo_original,
                size: data.archivo_data.size_formatted,
                cargado_en_sesion: true
            });
            
            updateFilesList();
            updateAddButton();
            
            // Limpiar formulario después de cargar
            setTimeout(() => {
                document.getElementById('tipoArchivo').value = '';
                document.getElementById('nombreDocumento').value = '';
                resetFileSelection();
                updateFileExtensions();
                updateAddButton();
            }, 1000);
            
        } else {
            throw new Error(data.message || 'Error al cargar archivo');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al cargar archivo: ' + error.message);
        
        // Restaurar botón
        loadButton.textContent = 'Cargar';
        loadButton.disabled = false;
        loadButton.style.background = '#2563eb';
        fileLoaded = false;
        updateAddButton();
    });
}

function updateAddButton() {
    const loadButton = document.getElementById('loadButton'); // Ahora se refiere al botón de carga
    const tipoArchivo = document.getElementById('tipoArchivo').value;
    const nombreDocumento = document.getElementById('nombreDocumento').value.trim();
    
    // El botón de carga se habilita si hay un tipo de archivo seleccionado, un archivo actual y un nombre de documento válido
    if (tipoArchivo && currentFile && nombreDocumento.length >= 3) {
        loadButton.disabled = false;
        loadButton.classList.add('active');
    } else {
        loadButton.disabled = true;
        loadButton.classList.remove('active');
    }
}

// La función agregarArchivo() ha sido eliminada ya que su lógica se integró en loadFile()
// function agregarArchivo() { ... }

function updateFilesList() {
    const filesList = document.getElementById('filesList');
    const fileCounter = document.getElementById('fileCounter');
    
    fileCounter.textContent = uploadedFiles.length;
    
    if (uploadedFiles.length === 0) {
        filesList.innerHTML = '<div class="upload-section-info">No se han cargado medios probatorios aún</div>';
        return;
    }
    
    filesList.innerHTML = uploadedFiles.map(fileData => `
        <div class="file-item">
            <div class="file-item-info">
                <div class="file-item-name">${fileData.nombre}</div>
                <div class="file-item-details">${fileData.tipo} - ${fileData.archivo} (${fileData.size})</div>
            </div>
            <button onclick="removeFile('${fileData.id}')" class="file-item-remove">Eliminar</button>
        </div>
    `).join('');
}


// MODIFICAR la función removeFile existente para usar la nueva función promisificada
function removeFile(fileId) {
    // Buscar el archivo en la lista
    const archivo = uploadedFiles.find(f => f.id === fileId);
    
    if (archivo && archivo.cargado_en_sesion) {
        // Si está cargado en sesión, eliminarlo del servidor
        eliminarArchivoDeSession(fileId)
            .then(() => {
                // Eliminar de la lista local
                uploadedFiles = uploadedFiles.filter(f => f.id !== fileId);
                updateFilesList();
                console.log('Archivo eliminado exitosamente');
            })
            .catch(error => {
                alert('Error al eliminar archivo: ' + error.message);
            });
    } else {
        // Si no está en sesión, eliminar solo localmente
        uploadedFiles = uploadedFiles.filter(f => f.id !== fileId);
        updateFilesList();
    }
}
// Nueva función para cargar archivos existentes desde sesión
function cargarArchivosDesdeSession() {
    const currentUrl = window.location.href;
    const isAnonima = currentUrl.includes('denuncia-anonima');
    const obtenerUrl = isAnonima ? 
        '{{ route("denuncia_anonima.medios_probatorios.obtener_archivos") }}' : 
        '{{ route("denuncia_sin_reserva.medios_probatorios.obtener_archivos") }}';
    
    fetch(obtenerUrl, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.archivos) {
            // Cargar archivos existentes
            uploadedFiles = data.archivos.map(archivo => ({
                id: archivo.id,
                tipo: archivo.tipo,
                nombre: archivo.nombre,
                archivo: archivo.archivo_original,
                size: archivo.size_formatted,
                cargado_en_sesion: true
            }));
            
            updateFilesList();
            console.log(`${data.total} archivos cargados desde sesión`);
        }
    })
    .catch(error => {
        console.error('Error cargando archivos desde sesión:', error);
    });
}
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// MODIFICAR la función saveAndContinue para asegurar que los datos se guarden correctamente
function saveAndContinue() {
    const formData = {
        cuenta_medios_probatorios: selectedOption,
        archivos: [], // Siempre vacío cuando se selecciona "no"
        total_archivos: 0,
        seccion: 'medios_probatorios',
        archivos_limpiados: selectedOption === 'no' // Indicador de que se limpiaron archivos
    };
    
    console.log('Guardando datos de medios probatorios:', formData);
    
    fetch('{{ route("denuncia_sin_reserva.medios_probatorios.guardar") }}', {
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
        if (data.success) {
            console.log('✅ Datos guardados correctamente');
            window.location.href = '{{ route("denuncia_sin_reserva.vista_previa") }}';
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al guardar: ' + error.message);
    });
}

function finalizarMedios() {
    const formData = {
        cuenta_medios_probatorios: 'si',
        archivos: uploadedFiles.map(f => ({
            id: f.id,
            tipo: f.tipo,
            nombre: f.nombre,
            archivo: f.archivo,
            size: f.size,
            cargado_en_sesion: f.cargado_en_sesion || false
        })),
        total_archivos_sesion: uploadedFiles.filter(f => f.cargado_en_sesion).length,
        seccion: 'medios_probatorios'
    };
    
    fetch('{{ route("denuncia_sin_reserva.medios_probatorios.guardar") }}', {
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
        if (data.success) {
            console.log(`Finalizando con ${data.archivos_guardados || 0} archivos en sesión`);
            window.location.href = '{{ route("denuncia_sin_reserva.vista_previa") }}';
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al guardar: ' + error.message);
    });
}

// Event listeners
document.getElementById('nombreDocumento').addEventListener('input', updateAddButton);

// Cargar datos existentes
// MODIFICAR el evento DOMContentLoaded para manejar mejor la carga inicial
document.addEventListener('DOMContentLoaded', function() {
    // Cargar archivos existentes desde sesión
    cargarArchivosDesdeSession();
    
    // Cargar datos existentes de la sección
    fetch('{{ route("denuncia_sin_reserva.datos") }}?seccion=medios_probatorios', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.datos && data.datos.cuenta_medios_probatorios) {
            const opcionGuardada = data.datos.cuenta_medios_probatorios;
            
            if (opcionGuardada === 'si') {
                // Si ya había seleccionado "sí", ir directo a la interfaz
                selectedOption = 'si';
                selectOption('si'); // Esto marcará visualmente la opción
                document.getElementById('questionView').style.display = 'none';
                document.getElementById('uploadView').style.display = 'flex';
            } else if (opcionGuardada === 'no') {
                // Si había seleccionado "no", marcar la opción pero mantener la vista de pregunta
                selectedOption = 'no';
                selectOption('no'); // Esto marcará visualmente la opción y limpiará archivos si los hay
            }
        }
    })
    .catch(error => {
        console.error('Error cargando datos:', error);
    });
});
</script>
@endpush
