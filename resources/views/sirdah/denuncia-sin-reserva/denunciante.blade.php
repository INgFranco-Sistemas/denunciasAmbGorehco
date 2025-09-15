@extends('layouts.app')
@section('title', 'Denunciante - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/denunciante.css') }}">

@section('content')
<!-- Header -->
<header class="fixed top-0 left-0 z-50 bg-emerald-600  mb-1 px-0 py-0 w-full">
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
  <!-- icono de navegacion presunto responsable-->
  <div class="nav-icon active">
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
  <div class="nav-icon">
      <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
          <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
          <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4l2 2h6a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
      </svg>
  </div>
    <!-- icono de navegacion denuncia-->
  <div class="nav-icon ">
      <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
          <path d="M6 2a2 2 0 00-2 2v16a2 2 0 002 2h9a2 2 0 002-2V9l-5-5H6zm7 1.5L18.5 9H13a1 1 0 01-1-1V3.5z"/>
      </svg>
  </div>
</div>

<!-- Main Content -->
<div class="main-container">
  <!-- Sidebar -->
  <div class="sidebar">
      <h2>Autorización de tratamiento de datos personales:</h2>
      <p style="text-align: justify;">Al haber elegido presentar una denuncia sin reserva de identidad y, en tanto se trate de una persona natural, de conformidad a lo dispuesto en la Ley N° 29733 - Ley de protección de datos personales y su Reglamento, los datos personales consignados (nombres, apellidos, dirección, teléfono, correo electrónico, entre otros) serán remitidos a las entidades públicas para el ejercicio de sus funciones en el ámbito de sus competencias. Asimismo, sus datos personales permitirán al Sirdah remitirle información relacionada a la gestión de su denuncia ambiental.</p>
      
      <div class="info-section">
          <div class="info-title">Tipo persona</div>
          <div class="info-text">Puedes registrar tu denuncia ambiental de dos maneras:</div>
          <div class="info-text"><strong>Persona natural:</strong> Ingresa tu número de documento de identidad y pulsa el botón "Buscar" para actualizar tu ubicación y dirección. Luego ingresa tus otros datos para avanzar al siguiente paso.</div>
          <div class="info-text"><strong>Persona jurídica:</strong> Ingresa el número de RUC y pulsa el botón "Buscar" para actualizar los datos de la lista.</div>
          <div class="info-text">* Es obligatorio pulsar el botón "Agregar persona" para continuar. Asimismo, al pulsar dicha opción podrá agregar más denunciantes.</div>
          <div class="info-text">* Si consigna un correo electrónico, usted autoriza expresamente que se le notifique únicamente vía correo electrónico.</div>
      </div>
  </div>
  
  <!-- Content Area -->
  <div class="content-area">
      <h1 class="form-title">Denunciantes</h1>
      
      <!-- Sección de búsqueda -->
      <div class="search-section">
          <div class="search-row">
              <div class="form-group">
                  <label class="form-label required">Tipo de documento</label>
                  <select class="form-select" id="tipoDocumento">
                      <option value="">Seleccionar</option>
                      <option value="dni">DNI</option>
                      <option value="ruc">RUC</option>
                  </select>
              </div>
              <div class="form-group">
                  <label class="form-label required">Nro de documento</label>
                  <input type="text" class="form-input" id="numeroDocumento" placeholder="Ingrese número de documento">
              </div>
              <button class="search-btn" onclick="buscarPersona()" id="buscarBtn">
                  <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                  </svg>
                  <span>Buscar</span>
                  <div class="loading" id="searchLoading"></div>
              </button>
          </div>
      </div>
      
      <!-- Sección de resultados -->
      <div class="results-section" id="resultsSection">
          <div class="results-title" id="personType">Datos del denunciante</div>
          <div class="person-info" id="personInfo">
              <!-- Los datos se llenarán dinámicamente -->
          </div>
          
          <!-- Campos adicionales -->
          <div class="additional-fields" id="additionalFields">
              <div class="fields-grid">
                  <div class="form-group" id="edadGroup">
                      <label class="form-label required">Edad</label>
                      <select class="form-select" id="edad">
                          <option value="">Seleccionar</option>
                          <option value="Entre 18 y 20 años">Entre 18 y 20 años</option>
                          <option value="Entre 21 y 30 años">Entre 21 y 30 años</option>
                          <option value="Entre 31 y 40 años">Entre 31 y 40 años</option>
                          <option value="Entre 41 y 50 años">Entre 41 y 50 años</option>
                          <option value="Entre 51 y 60 años">Entre 51 y 60 años</option>
                          <option value="Más de 60 años">Más de 60 años</option>
                      </select>
                  </div>
                  <div class="form-group" id="generoGroup">
                      <label class="form-label required">Género</label>
                      <select class="form-select" id="genero">
                          <option value="">Seleccionar</option>
                          <option value="Masculino">Masculino</option>
                          <option value="Femenino">Femenino</option>
                          <option value="Otro">Otro</option>
                      </select>
                  </div>
                  <div class="form-group">
                      <label class="form-label required">Correo electrónico</label>
                      <input type="email" class="form-input" id="email" placeholder="ejemplo@correo.com">
                  </div>
                  <div class="form-group">
                      <label class="form-label">Celular</label>
                      <input type="text" class="form-input" id="celular" placeholder="999999999" inputmode="numeric" pattern="[0-9]*">
                  </div>
              </div>
              
              <button class="add-btn" onclick="agregarDenunciante()" id="addBtn" disabled>
                  <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                  </svg>
                  Agregar persona
              </button>
          </div>
      </div>
      
      <!-- Tabla de denunciantes -->
      <div class="denunciantes-table" id="denunciantesTable" style="display: none;">
          <div class="table-header">Listado de denunciantes</div>
          <div class="table-content">
              <table class="table">
                  <thead>
                      <tr>
                          <th>N°</th>
                          <th>Nro documento</th>
                          <th>Nombre / Razón social</th>
                          <th>Acciones</th>
                          <th>Representante</th>
                      </tr>
                  </thead>
                  <tbody id="denunciantesTableBody">
                      <!-- Los denunciantes se llenarán dinámicamente -->
                  </tbody>
              </table>
          </div>
      </div>
      
      <div class="navigation-controls">
          <a href="{{ route('home') }}" class="nav-btn secondary">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
              </svg>
              Regresar
          </a>
          <button onclick="continueToNext()" class="nav-btn primary" id="continueBtn" disabled>
              <span>Continuar</span>
              <div class="loading" id="loading"></div>
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
              </svg>
          </button>
      </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
let personaEncontrada = null;
let editingIndex = -1;
let denunciantes = [];

function buscarPersona() {
  const tipoDocumento = document.getElementById('tipoDocumento').value;
  const numeroDocumento = document.getElementById('numeroDocumento').value.trim();
  
  if (!tipoDocumento || !numeroDocumento) {
      showNotification('Seleccione el tipo de documento e ingrese el número', 'warning');
      return;
  }
  
  // Validar longitud según tipo de documento
  if (tipoDocumento === 'dni' && numeroDocumento.length !== 8) {
      showNotification('El DNI debe tener 8 dígitos', 'warning');
      return;
  }
  
  if (tipoDocumento === 'ruc' && numeroDocumento.length !== 11) {
      showNotification('El RUC debe tener 11 dígitos', 'warning');
      return;
  }

  // **NUEVA VALIDACIÓN: Verificar si el documento ya existe en la lista de denunciantes**
  const documentoExistente = denunciantes.some((denunciante, idx) => {
      if (editingIndex !== -1 && editingIndex === idx) {
          return false; // Permitir editar el mismo documento
      }
      const docToCheck = tipoDocumento === 'dni' ? denunciante.dni : denunciante.ruc;
      return docToCheck === numeroDocumento;
  });

  if (documentoExistente) {
      showNotification('El número de documento ya ha sido agregado como denunciante.', 'warning');
      return; // Detener la búsqueda si el documento ya existe
  }
  
  const buscarBtn = document.getElementById('buscarBtn');
  const loading = document.getElementById('searchLoading');
  const btnText = buscarBtn.querySelector('span');
  
  // Mostrar loading
  buscarBtn.disabled = true;
  loading.style.display = 'block';
  btnText.textContent = 'Buscando...';
  
  // Realizar búsqueda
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
  .then(response => {
      if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
  })
  .then(data => {
      console.log('Respuesta de la API:', data);
      if (data.success && data.data) {
          mostrarResultados(data.data);
          personaEncontrada = data.data;
          showNotification('Persona encontrada correctamente', 'success');
      } else {
          throw new Error(data.message || 'No se encontraron datos');
      }
  })
  .catch(error => {
      console.error('Error en búsqueda:', error);
      showNotification('Error en la búsqueda: ' + error.message, 'error');
      document.getElementById('resultsSection').classList.remove('show');
      document.getElementById('additionalFields').classList.remove('show'); // Ocultar campos adicionales también
      personaEncontrada = null;
  })
  .finally(() => {
      // Restaurar botón
      buscarBtn.disabled = false;
      loading.style.display = 'none';
      btnText.textContent = 'Buscar';
  });
}

function mostrarResultados(data) {
  console.log('Mostrando resultados:', data);
  
  const resultsSection = document.getElementById('resultsSection');
  const personType = document.getElementById('personType');
  const personInfo = document.getElementById('personInfo');
  const additionalFields = document.getElementById('additionalFields');
  const edadGroup = document.getElementById('edadGroup');
  const generoGroup = document.getElementById('generoGroup');
  
  // Mostrar sección de resultados
  resultsSection.classList.add('show');
  additionalFields.classList.add('show');
  
  // Actualizar tipo de persona
  personType.textContent = data.tipo === 'natural' ? 'Persona Natural' : 'Persona Jurídica';
  
  // Generar información de la persona
  let infoHTML = '';
  
  if (data.tipo === 'natural') {
      infoHTML = `
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">Nombres, Apellidos</div>
                  <div class="info-value">${data.nombre_completo || 'No especificado'}</div>
              </div>
          </div>
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">DNI</div>
                  <div class="info-value">${data.dni || 'No especificado'}</div>
              </div>
          </div>
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">Departamento / Provincia / Distrito</div>
                  <div class="info-value">${(data.departamento || 'No especificado')} / ${(data.provincia || 'No especificado')} / ${(data.distrito || 'No especificado')}</div>
              </div>
          </div>
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">Dirección</div>
                  <div class="info-value">${data.direccion || 'No especificado'}</div>
              </div>
          </div>
      `;
      edadGroup.style.display = 'block';
      generoGroup.style.display = 'block';
  } else {
      infoHTML = `
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">Razón Social</div>
                  <div class="info-value">${data.razon_social || 'No especificado'}</div>
              </div>
          </div>
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4z"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">RUC</div>
                  <div class="info-value">${data.ruc || 'No especificado'}</div>
              </div>
          </div>
          <div class="info-item">
              <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
              </svg>
              <div class="info-content">
                  <div class="info-label">Departamento / Provincia / Distrito</div>
                  <div class="info-value">${(data.departamento || 'No especificado')} / ${(data.provincia || 'No especificado')} / ${(data.distrito || 'No especificado')}</div>
              </div>
          </div>
          
      `;
      edadGroup.style.display = 'none';
      generoGroup.style.display = 'none';
  }
  
  personInfo.innerHTML = infoHTML;
  
  // Limpiar campos adicionales
  document.getElementById('edad').value = '';
  document.getElementById('genero').value = '';
  document.getElementById('email').value = '';
  document.getElementById('celular').value = '';
  
  validateAdditionalFields();
}

function validateAdditionalFields() {
  const email = document.getElementById('email').value.trim();
  const addBtn = document.getElementById('addBtn');
  
  let isValid = email && personaEncontrada;
  
  // Si es persona natural, validar edad y género
  if (personaEncontrada && personaEncontrada.tipo === 'natural') {
      const edad = document.getElementById('edad').value;
      const genero = document.getElementById('genero').value;
      isValid = isValid && edad && genero;
  }
  
  addBtn.disabled = !isValid;
}

function agregarDenunciante() {
  if (!personaEncontrada) {
      showNotification('Debe buscar una persona primero', 'warning');
      return;
  }
  
  const email = document.getElementById('email').value.trim();
  if (!email) {
      showNotification('El email es obligatorio', 'warning');
      return;
  }
  
  // **NUEVA VALIDACIÓN: Verificar formato de correo electrónico**
  if (!isValidEmail(email)) {
      showNotification('Debe ingresar un correo electrónico válido (ej. usuario@dominio.com)', 'error');
      return; // Detener la ejecución si el email no es válido
  }
  
  // Validar campos adicionales para persona natural
  if (personaEncontrada.tipo === 'natural') {
      const edad = document.getElementById('edad').value;
      const genero = document.getElementById('genero').value;
      
      if (!edad || !genero) {
          showNotification('Edad y género son obligatorios para persona natural', 'warning');
          return;
      }
  }
  
  const celular = document.getElementById('celular').value.trim();
  
  // Crear objeto denunciante
  const denunciante = {
      ...personaEncontrada,
      edad: document.getElementById('edad').value,
      genero: document.getElementById('genero').value,
      email: email,
      celular: celular,
      es_representante: editingIndex >= 0 ? denunciantes[editingIndex].es_representante : false
  };
  
  console.log('Enviando denunciante:', denunciante);
  
  const isEditing = editingIndex >= 0;
  const successMessage = isEditing ? 'Denunciante actualizado correctamente' : 'Denunciante agregado correctamente';
  
  // Enviar al servidor
  fetch('{{ route("denuncia_sin_reserva.denunciante.guardar") }}', {
      method: 'POST',
      headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
      },
      body: JSON.stringify({
          denunciante: denunciante,
          editing_index: editingIndex
      })
  })
  .then(response => {
      if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
  })
  .then(data => {
      console.log('Respuesta del servidor:', data);
      if (data.success) {
          showNotification(successMessage, 'success');
          loadDenunciantes();
          clearForm();
      } else {
          throw new Error(data.message || 'Error al procesar denunciante');
      }
  })
  .catch(error => {
      console.error('Error:', error);
      showNotification('Error: ' + error.message, 'error');
  });
}

function loadDenunciantes() {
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
      console.log('Denunciantes cargados:', data);
      if (data.success) {
          denunciantes = data.denunciantes || [];
          updateDenunciantesList();
          updateContinueButton();
      }
  })
  .catch(error => {
      console.error('Error al cargar denunciantes:', error);
  });
}

function updateDenunciantesList() {
  const denunciantesTable = document.getElementById('denunciantesTable');
  const denunciantesTableBody = document.getElementById('denunciantesTableBody');
  
  if (denunciantes.length === 0) {
      denunciantesTable.style.display = 'none';
      return;
  }
  
  denunciantesTable.style.display = 'block';
  
  denunciantesTableBody.innerHTML = denunciantes.map((denunciante, index) => {
      const documento = denunciante.dni || denunciante.ruc || 'No especificado';
      const nombre = denunciante.nombre_completo || denunciante.razon_social || 'No especificado';
      
      return `
          <tr>
              <td>${index + 1}</td>
              <td>${documento}</td>
              <td>${nombre}</td>
              <td>
                  <button class="action-btn edit" onclick="editDenunciante(${index})" title="Editar">
                      ✏️
                  </button>
                  <button class="action-btn delete" onclick="deleteDenunciante(${index})" title="Eliminar">
                      🗑️
                  </button>
              </td>
              <td>
                  <div class="representative-checkbox ${denunciante.es_representante ? 'checked' : ''}" 
                       onclick="toggleRepresentante(${index})"></div>
              </td>
          </tr>
      `;
  }).join('');
}

function editDenunciante(index) {
  if (index < 0 || index >= denunciantes.length) {
      showNotification('Denunciante no encontrado', 'error');
      return;
  }
  
  const denunciante = denunciantes[index];
  editingIndex = index;
  personaEncontrada = denunciante;
  
  // Llenar el formulario principal con los datos del denunciante
  document.getElementById('tipoDocumento').value = denunciante.tipo === 'natural' ? 'dni' : 'ruc';
  document.getElementById('numeroDocumento').value = denunciante.dni || denunciante.ruc || '';
  
  // Mostrar los resultados
  mostrarResultados(denunciante);
  
  // Llenar campos editables
  document.getElementById('edad').value = denunciante.edad || '';
  document.getElementById('genero').value = denunciante.genero || '';
  document.getElementById('email').value = denunciante.email || '';
  document.getElementById('celular').value = denunciante.celular || '';
  
  // Cambiar el texto del botón
  const addBtn = document.getElementById('addBtn');
  addBtn.innerHTML = `
      <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
          <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.828-2.828z"/>
      </svg>
      Actualizar persona
  `;
  addBtn.disabled = false;
  
  validateAdditionalFields();
  
  showNotification('Editando denunciante. Modifique los campos y presione "Actualizar persona"', 'warning');
}

function toggleRepresentante(index) {
  if (index < 0 || index >= denunciantes.length) {
      showNotification('Denunciante no encontrado', 'error');
      return;
  }
  
  const esRepresentante = !denunciantes[index].es_representante;
  
  fetch('{{ route("denuncia_sin_reserva.representante.toggle") }}', {
      method: 'POST',
      headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
      },
      body: JSON.stringify({
          index: index,
          es_representante: esRepresentante
      })
  })
  .then(response => {
      if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
  })
  .then(data => {
      if (data.success) {
          loadDenunciantes();
      } else {
          throw new Error(data.message || 'Error al actualizar representante');
      }
  })
  .catch(error => {
      console.error('Error:', error);
      showNotification('Error: ' + error.message, 'error');
  });
}

function deleteDenunciante(index) {
  if (index < 0 || index >= denunciantes.length) {
      showNotification('Denunciante no encontrado', 'error');
      return;
  }
  
  if (!confirm('¿Está seguro de eliminar este denunciante?')) {
      return;
  }
  
  fetch('{{ route("denuncia_sin_reserva.denunciante.eliminar") }}', {
      method: 'DELETE',
      headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
      },
      body: JSON.stringify({
          index: index
      })
  })
  .then(response => {
      if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
  })
  .then(data => {
      if (data.success) {
          showNotification('Denunciante eliminado correctamente', 'success');
          loadDenunciantes();
      } else {
          throw new Error(data.message || 'Error al eliminar denunciante');
      }
  })
  .catch(error => {
      console.error('Error:', error);
      showNotification('Error: ' + error.message, 'error');
  });
}

function clearForm() {
  document.getElementById('tipoDocumento').value = '';
  document.getElementById('numeroDocumento').value = '';
  document.getElementById('edad').value = '';
  document.getElementById('genero').value = '';
  document.getElementById('email').value = '';
  document.getElementById('celular').value = '';
  
  document.getElementById('resultsSection').classList.remove('show');
  document.getElementById('additionalFields').classList.remove('show');
  
  personaEncontrada = null;
  editingIndex = -1;
  
  // Resetear el botón
  const addBtn = document.getElementById('addBtn');
  addBtn.innerHTML = `
      <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
      </svg>
      Agregar persona
  `;
  addBtn.disabled = true;
}

function updateContinueButton() {
  const continueBtn = document.getElementById('continueBtn');
  continueBtn.disabled = denunciantes.length === 0;
}

function continueToNext() {
  if (denunciantes.length === 0) {
      showNotification('Debe registrar al menos un denunciante', 'warning');
      return;
  }
  
  window.location.href = '{{ route("denuncia_sin_reserva.ubicacion") }}';
}

// Event listeners
document.getElementById('email').addEventListener('input', validateAdditionalFields);
document.getElementById('edad').addEventListener('change', validateAdditionalFields);
document.getElementById('genero').addEventListener('change', validateAdditionalFields);

document.getElementById('numeroDocumento').addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
      e.preventDefault();
      buscarPersona();
  }
});

// Limpiar el número de documento al cambiar el tipo de documento
document.getElementById('tipoDocumento').addEventListener('change', function() {
    document.getElementById('numeroDocumento').value = ''; // Limpia el campo de número de documento
    // Opcional: También puedes ocultar la sección de resultados si se cambia el tipo de documento después de una búsqueda
    document.getElementById('resultsSection').classList.remove('show');
    document.getElementById('additionalFields').classList.remove('show');
    personaEncontrada = null;
    editingIndex = -1;
    // Resetear el botón "Agregar persona"
    const addBtn = document.getElementById('addBtn');
    addBtn.innerHTML = `
        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
        </svg>
        Agregar persona
    `;
    addBtn.disabled = true;
});


// Función auxiliar para validar el formato del correo electrónico
function isValidEmail(email) {
    // Expresión regular simple para una validación básica de email
    return /\S+@\S+\.\S/.test(email);
}

// Mostrar notificaciones
function showNotification(message, type = 'info') {
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.textContent = message;
  
  document.body.appendChild(notification);
  
  setTimeout(() => {
      notification.remove();
  }, 5000);
}

// Cargar denunciantes al iniciar
document.addEventListener('DOMContentLoaded', function() {
  loadDenunciantes();

  // **NUEVA LÓGICA: Restringir entrada de celular a solo números**
  const celularInput = document.getElementById('celular');
  if (celularInput) {
      celularInput.addEventListener('keypress', function(event) {
          // Permitir solo dígitos (0-9)
          const charCode = (event.which) ? event.which : event.keyCode;
          if (charCode > 31 && (charCode < 48 || charCode > 57)) {
              event.preventDefault();
          }
      });
  }
});

</script>
@endpush
