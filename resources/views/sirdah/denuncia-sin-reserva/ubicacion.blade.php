@extends('layouts.app')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/ubicacion.css') }}">
@section('title', 'Ubicación de la Denuncia Sin Reserva - SIRDAH')
@section('content')
<!-- Loader de pantalla completa -->
<div class="page-loader" id="pageLoader">
  <div class="loader-content">
      <div class="loader-icon">
          <svg fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
          </svg>
      </div>
      <h1 class="loader-title">Sistema Regional de Denuncias</h1>
      <h2 class="loader-title">Ambientales de Huánuco</h2>
      <div class="loader-progress">
          <div class="loader-progress-bar"></div>
      </div>
  </div>
</div>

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
      </div>
  </div>
</header>


<!-- iconos de navegacion -->
   <!-- icono de navegacion home-->
<div class="nav-bar">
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
    <div class="nav-icon active">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
        </svg>
    </div>
     <!-- icono de navegacion problemas-->
    <div class="nav-icon">
        <svg width="28" height="25" fill="currentColor" viewBox="0 0 25 25">
            <path fill-rule="evenodd" d="M12 2a10 10 0 00-7.07 17.07A10 10 0 0012 22a10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" clip-rule="evenodd"/>
        </svg>
    </div>
     <!-- icono de navegacion presunto responsable-->
    <div class="nav-icon">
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

<!-- Tutorial Overlay -->
<div class="tutorial-overlay" id="tutorialOverlay">
  <div class="tutorial-tooltip" id="tutorialTooltip">
      <div class="tutorial-arrow" id="tutorialArrow"></div>
      <div class="tutorial-content">
          <h3 id="tutorialTitle">Título del Tutorial</h3>
          <p id="tutorialText">Descripción del paso</p>
          <div class="tutorial-progress">
              <span id="currentStep">1</span> de <span id="totalSteps">5</span>
          </div>
          <div class="tutorial-buttons">
              <button onclick="skipTutorial()" class="tutorial-btn skip">Omitir</button>
              <button onclick="nextTutorialStep()" class="tutorial-btn next" id="nextBtn">Siguiente</button>
          </div>
      </div>
  </div>
</div>

<div class="main-container">
  <!-- Sidebar -->
  <div class="sidebar">
      <h2>¿Dónde sucede?</h2>
      <p style="text-align: justify;">Localiza la ubicación del lugar exacto donde ocurren los hechos que, presuntamente, generan la afectación ambiental.</p>
      
      <button class="geo-btn" id="geoBtn" onclick="getCurrentLocation()">
          <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0 0 13 3.06V1h-2v2.06A8.994 8.994 0 0 0 3.06 11H1v2h2.06A8.994 8.994 0 0 0 11 20.94V23h2v-2.06A8.994 8.994 0 0 0 20.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/>
          </svg>
          <span>Localice su ubicación actual</span>
          <div class="loading" id="geoLoading"></div>
      </button>
      
      <!-- Lista de ubicaciones registradas -->
      <div class="locations-list" id="locationsList">
          <!-- Las ubicaciones se cargarán aquí dinámicamente -->
      </div>
  </div>
  
  <!-- Agregando formulario manual de ubicación completo -->
  <!-- Formulario Manual de Ubicación -->
  <div class="manual-form-container">
      <div class="manual-form-header">
          <h3>Registro Manual de Ubicación</h3>
          <p>Complete los datos de ubicación manualmente</p>
      </div>
      
      <form id="manualLocationForm" class="manual-form">
          <!-- Solo un tab de Ubicación -->
          <div class="tab-content active" id="ubicacion-tab">
              <div class="form-group">
                  <label for="departamento">Departamento <span class="required">*</span></label>
                  <select id="departamento" name="departamento" class="form-select" required>
                      <option value="HUÁNUCO" selected>Huánuco</option>
                  </select>
              </div>
              
              <div class="form-group">
                  <label for="provincia">Provincia <span class="required">*</span></label>
                  <select id="provincia" name="provincia" class="form-select" required>
                      <option value="">Seleccionar</option>
                      <option value="HUÁNUCO">Huánuco</option>
                      <option value="AMBO">Ambo</option>
                      <option value="DOS DE MAYO">Dos de Mayo</option>
                      <option value="HUACAYBAMBA">Huacaybamba</option>
                      <option value="HUAMALÍES">Huamalíes</option>
                      <option value="LEONCIO PRADO">Leoncio Prado</option>
                      <option value="MARAÑÓN">Marañón</option>
                      <option value="PACHITEA">Pachitea</option>
                      <option value="PUERTO INCA">Puerto Inca</option>
                      <option value="LAURICOCHA">Lauricocha</option>
                      <option value="YAROWILCA">Yarowilca</option>
                  </select>
              </div>
              
              <div class="form-group">
                  <label for="distrito">Distrito <span class="required">*</span></label>
                  <select id="distrito" name="distrito" class="form-select" required>
                      <option value="">Seleccionar</option>
                  </select>
              </div>
              
              <div class="form-group">
                  <label for="direccion">Dirección</label>
                  <input type="text" id="direccion" name="direccion" class="form-input" placeholder="Ingrese la dirección específica">
              </div>
              
              <!-- Separador visual -->
              <div class="coordinates-section">
                  <h4 class="coordinates-title">
                      <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                      </svg>
                      Coordenadas (Opcional)
                  </h4>
                  <p class="coordinates-description">Si conoce las coordenadas exactas, puede ingresarlas aquí</p>
                  
                  <div class="coordinates-row">
                      <div class="form-group">
                          <label for="latitud">Latitud</label>
                          <input type="number" id="latitud" name="latitud" class="form-input" 
                                 placeholder="Ej: -9.9306" step="0.000001" min="-90" max="90">
                      </div>
                      
                      <div class="form-group">
                          <label for="longitud">Longitud</label>
                          <input type="number" id="longitud" name="longitud" class="form-input" 
                                 placeholder="Ej: -76.2422" step="0.000001" min="-180" max="180">
                      </div>
                  </div>
              </div>
              
              <button type="submit" class="register-manual-btn">
                  <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                  </svg>
                  Registrar Ubicación
              </button>
          </div>
      </form>
  </div>
  
  <!-- Map Container -->
  <div class="map-container">
      <!-- Search Bar -->
      <div class="search-container" id="searchContainer">
          <div class="search-box">
              <input type="text" id="searchInput" class="search-input" placeholder="Buscar dirección, distrito, provincia o lugar específico">
              <button class="search-btn" onclick="searchLocation()">
                  <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                  </svg>
              </button>
          </div>
          <div class="search-suggestions" id="searchSuggestions">
              <!-- Sugerencias de búsqueda aparecerán aquí -->
          </div>
      </div>
      
      <!-- Map -->
      <div id="map"></div>
      
      <!-- Map Controls -->
      <div class="map-controls" id="mapControls">
          <!-- Zoom Controls -->
          <div class="control-group zoom-controls">
              <button class="zoom-btn" onclick="zoomIn()">+</button>
              <button class="zoom-btn" onclick="zoomOut()">−</button>
          </div>
          
          <!-- Map View Controls -->
          <div class="control-group map-view-controls" id="viewControls">
              <button class="view-toggle-btn active" id="satelliteViewBtn" onclick="toggleMapView('satellite')" data-tooltip="Vista Satelital con Calles">
                  <svg fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                  </svg>
              </button>
              <button class="view-toggle-btn" id="mapViewBtn" onclick="toggleMapView('map')" data-tooltip="Vista de Mapa">
                  <svg fill="currentColor" viewBox="0 0 24 24">
                      <path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM10 5.47l4 1.4v11.66l-4-1.4V5.47zm-5 .99l3-1.01v11.7l-3 1.16V6.46zm14 11.08l-3 1.01V6.86l3-1.16v11.84z"/>
                  </svg>
              </button>
          </div>
      </div>

      <!-- Ventana emergente de dirección -->
      <div class="address-popup" id="addressPopup">
          <div id="addressText">Dirección: Cargando...</div>
      </div>
      
      <!-- Register Button -->
      <button id="registerBtn" class="register-btn" onclick="registerLocation()" disabled>
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
          </svg>
          <span>Registrar Ubicación</span>
          <div class="loading" id="registerLoading"></div>
      </button>
      
      <!-- Navigation Controls -->
      <div class="navigation-controls">
          <a href="{{ route('denuncia_sin_reserva.denunciante') }}" class="nav-btn secondary">
              <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
              </svg>
              Regresar
          </a>
          <button onclick="continueToForm()" class="nav-btn primary" disabled id="continueBtn">
              Continuar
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
let map;
let currentMarker;
let currentLat = -9.9306;  // Latitud de Huánuco
let currentLng = -76.2422; // Longitud de Huánuco
let registeredLocations = [];
let locationMarkers = [];
let currentAddress = '';
let currentMapView = 'satellite';
let mapLayer;
let satelliteLayer;
let tutorialStep = 0;
let searchTimeout;
let userLocationObtained = false;

// Mapeo de distritos por provincia
const distritosHuanuco = {
  'HUÁNUCO': [
      'HUÁNUCO', 'AMARILIS', 'CHINCHAO', 'CHURUBAMBA', 'MARGOS', 
      'QUISQUI', 'SAN FRANCISCO DE CAYRAN', 'SAN PEDRO DE CHAULAN', 
      'SANTA MARÍA DEL VALLE', 'YARUMAYO', 'PILLCO MARCA'
  ],
  'AMBO': [
      'AMBO', 'CAYNA', 'COLPAS', 'CONCHAMARCA', 'HUACAR', 'SAN FRANCISCO', 
      'SAN RAFAEL', 'TOMAY KICHWA'
  ],
  'DOS DE MAYO': [
      'LA UNIÓN', 'CHUQUIS', 'MARÍAS', 'PACHAS', 'QUIVILLA', 'RIPAN', 
      'SHUNQUI', 'SILLAPATA', 'YANAS'
  ],
  'HUACAYBAMBA': [
      'HUACAYBAMBA', 'CANCHABAMBA', 'COCHABAMBA', 'PINRA'
  ],
  'HUAMALÍES': [
      'LLATA', 'ARANCAY', 'CHAVÍN DE PARIARCA', 'JACAS GRANDE', 'JIRCAN', 
      'MIRAFLORES', 'MONZÓN', 'PUNCHAO', 'PUÑOS', 'SINGA', 'TANTAMAYO'
  ],
  'LEONCIO PRADO': [
      'RUPA-RUPA', 'DANIEL ALOMÍAS ROBLES', 'HERMILIO VALDIZÁN', 
      'JOSÉ CRESPO Y CASTILLO', 'LUYANDO', 'MARIANO DÁMASO BERAÚN'
  ],
  'MARAÑÓN': [
      'AUCAYACU', 'LA MORADA', 'SANTA ROSA DE ALTO YANAJANCA'
  ],
  'PACHITEA': [
      'PANAO', 'CHAGLLA', 'MOLINO', 'UMARI'
  ],
  'PUERTO INCA': [
      'PUERTO INCA', 'CODO DEL POZUZO', 'HONORIA', 'TOURNAVISTA', 'YUYAPICHIS'
  ],
  'LAURICOCHA': [
      'JESÚS', 'BAÑOS', 'JIVIA', 'QUEROPALCA', 'RONDOS', 'SAN FRANCISCO DE ASÍS', 
      'SAN MIGUEL DE CAURI'
  ],
  'YAROWILCA': [
      'CHAVINILLO', 'CAHUAC', 'CHACABAMBA', 'APARICIO POMARES', 'JACAS CHICO', 
      'OBAS', 'PAMPAMARCA', 'CHORAS'
  ]
};

// Tutorial steps 
const tutorialSteps = [
  {
      title: "Búsqueda de Ubicaciones",
      text: "Utiliza esta barra para buscar direcciones específicas, distritos, provincias o lugares.",
      target: "#searchContainer",
      position: "bottom"
  },
  {
      title: "Vista Satelital",
      text: "Cambia a vista satelital para ver imágenes reales del terreno.",
      target: "#satelliteViewBtn",
      position: "left"
  },
  {
      title: "Vista de Mapa",
      text: "Usa la vista de mapa para ver calles y nombres de lugares.",
      target: "#mapViewBtn",
      position: "left"
  },
  {
      title: "Geolocalización",
      text: "Obtén tu ubicación actual usando el GPS de tu dispositivo.",
      target: "#geoBtn",
      position: "right"
  },
  {           
      title: "Registrar Ubicación",
      text: "Haz clic aquí para registrar la ubicación seleccionada en el mapa.",
      target: "#registerBtn",
      position: "top"
  }
];

// Inicialización del formulario manual
document.addEventListener('DOMContentLoaded', function() {
  initManualForm();
  initUserLocation();
  setupSearchSuggestions();
  
document.getElementById('searchInput').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
          e.preventDefault();
          searchLocation();
      }
  });
});

function initManualForm() {
  // Manejar cambio de provincia
  const provinciaSelect = document.getElementById('provincia');
  const distritoSelect = document.getElementById('distrito');
  
  provinciaSelect.addEventListener('change', function() {
      const provincia = this.value;
      distritoSelect.innerHTML = '<option value="">Seleccionar</option>';
      
      if (provincia && distritosHuanuco[provincia]) {
          distritosHuanuco[provincia].forEach(distrito => {
              const option = document.createElement('option');
              option.value = distrito;
              option.textContent = distrito;
              distritoSelect.appendChild(option);
          });
      }
  });
  
  // Manejar envío del formulario
  document.getElementById('manualLocationForm').addEventListener('submit', function(e) {
      e.preventDefault();
      registerManualLocation();
  });
}

// Para manejar mejor el formulario manual
function registerManualLocation() {
    const form = document.getElementById('manualLocationForm');
    const formData = new FormData(form);
    
    const departamento = formData.get('departamento');
    const provincia = formData.get('provincia');
    const distrito = formData.get('distrito');
    const direccion = formData.get('direccion');
    const latitud = formData.get('latitud');
    const longitud = formData.get('longitud');
    
    // Validar campos obligatorios
    if (!provincia || !distrito) {
        showNotification('Por favor complete todos los campos obligatorios', 'warning');
        return;
    }
    
    // Validar coordenadas si se proporcionaron
    if ((latitud && latitud.trim() !== '' && (!longitud || longitud.trim() === '')) || 
        (longitud && longitud.trim() !== '' && (!latitud || latitud.trim() === ''))) {
        showNotification('Si ingresa coordenadas, debe completar tanto latitud como longitud', 'warning');
        return;
    }
    
    //  Validar rangos de coordenadas
    if (latitud && latitud.trim() !== '' && longitud && longitud.trim() !== '') {
        const lat = parseFloat(latitud);
        const lng = parseFloat(longitud);
        
        if (isNaN(lat) || isNaN(lng)) {
            showNotification('Las coordenadas deben ser números válidos', 'warning');
            return;
        }
        
        if (lat < -90 || lat > 90) {
            showNotification('La latitud debe estar entre -90 y 90 grados', 'warning');
            return;
        }
        
        if (lng < -180 || lng > 180) {
            showNotification('La longitud debe estar entre -180 y 180 grados', 'warning');
            return;
        }
    }
    
    // Preparar datos con manejo explícito de coordenadas opcionales
    const ubicacionData = {
        departamento: departamento,
        provincia: provincia,
        distrito: distrito,
        direccion: direccion || 'Dirección no especificada',
        tipo_ubicacion: 'manual',
        // Solo incluir coordenadas si fueron proporcionadas y no están vacías
        latitud: (latitud && latitud.trim() !== '') ? parseFloat(latitud) : null,
        longitud: (longitud && longitud.trim() !== '') ? parseFloat(longitud) : null
    };
    
    console.log('Enviando datos de ubicación manual:', ubicacionData);
    
    fetch('{{ route("denuncia_sin_reserva.ubicacion.guardar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(ubicacionData)
    })
    .then(response => {
        console.log('📡 Respuesta del servidor:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('📋 Datos de respuesta:', data);
        
        if (data.success) {
            const newLocation = {
                id: data.ubicacion_id,
                lat: ubicacionData.latitud,
                lng: ubicacionData.longitud,
                address: ubicacionData.direccion,
                distrito: ubicacionData.distrito,
                provincia: ubicacionData.provincia,
                departamento: ubicacionData.departamento,
                timestamp: new Date(),
                tipo_ubicacion: 'manual',
                coordenadas_ingresadas: !!(ubicacionData.latitud && ubicacionData.longitud)
            };
            
            registeredLocations.push(newLocation);
            addLocationToList(newLocation);
            
            // Solo agregar marcador si hay coordenadas válidas
            if (newLocation.lat && newLocation.lng) {
                addLocationMarker(newLocation);
                console.log('Marcador agregado al mapa con coordenadas:', newLocation.lat, newLocation.lng);
            } else {
                console.log('Ubicación manual sin coordenadas - no se agrega marcador');
            }
            
            document.getElementById('continueBtn').disabled = false;
            
            const mensaje = newLocation.coordenadas_ingresadas ? 
                'Ubicación manual con coordenadas registrada correctamente' :
                'Ubicación manual registrada correctamente (sin coordenadas)';
            
            showNotification(mensaje, 'success');
            
            // Limpiar formulario
            form.reset();
            document.getElementById('departamento').value = 'HUÁNUCO';
            document.getElementById('distrito').innerHTML = '<option value="">Seleccionar</option>';
            
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error(' Error al registrar ubicación manual:', error);
        showNotification('Error al registrar la ubicación: ' + error.message, 'error');
    });
}


// Función para obtener ubicación del usuario con prioridad a Huánuco
function initUserLocation() {
  if ('geolocation' in navigator) {
      navigator.geolocation.getCurrentPosition(
          function(position) {
              const userLat = position.coords.latitude;
              const userLng = position.coords.longitude;
              
              // Verificar si el usuario está en Huánuco (rango aproximado)
              // Huánuco está aproximadamente entre -11.5 y -8.5 de latitud, y -77.5 y -74.5 de longitud
              if (userLat >= -11.5 && userLat <= -8.5 && userLng >= -77.5 && userLng <= -74.5) {
                  currentLat = userLat;
                  currentLng = userLng;
                  userLocationObtained = true;
                  showNotification('Ubicación detectada en Huánuco', 'success');
              } else {
                  // Si no está en Huánuco, usar coordenadas por defecto de Huánuco
                  showNotification('Ubicación detectada fuera de Huánuco. Mostrando mapa de Huánuco.', 'info');
              }
              
              initMap();
              hideLoader();
          },
          function(error) {
              console.log('No se pudo obtener la ubicación del usuario, usando ubicación por defecto de Huánuco');
              initMap();
              hideLoader();
          },
          {
              enableHighAccuracy: true,
              timeout: 10000,
              maximumAge: 300000
          }
      );
  } else {
      // Si no hay geolocalización, usar ubicación por defecto de Huánuco
      initMap();
      hideLoader();
  }
}

// Función para ocultar el loader
function hideLoader() {
  const loader = document.getElementById('pageLoader');
  loader.classList.add('hidden');
  setTimeout(() => {
      loader.style.display = 'none';
  }, 500);
}


// Tutorial functions 
function startTutorial() {
  tutorialStep = 0;
  showTutorialStep();
  
  // Agregar listeners para reposicionamiento automático
  window.addEventListener('resize', repositionTutorial);
  window.addEventListener('orientationchange', repositionTutorial);
}

function showTutorialStep() {
  const overlay = document.getElementById('tutorialOverlay');
  const tooltip = document.getElementById('tutorialTooltip');
  const arrow = document.getElementById('tutorialArrow');
  const title = document.getElementById('tutorialTitle');
  const text = document.getElementById('tutorialText');
  const currentStepSpan = document.getElementById('currentStep');
  const totalStepsSpan = document.getElementById('totalSteps');
  const nextBtn = document.getElementById('nextBtn');
  
  if (tutorialStep >= tutorialSteps.length) {
      closeTutorial();
      return;
  }
  
  const step = tutorialSteps[tutorialStep];
  
  // Actualizar contenido
  title.textContent = step.title;
  text.textContent = step.text;
  currentStepSpan.textContent = tutorialStep + 1;
  totalStepsSpan.textContent = tutorialSteps.length;
  
  // Actualizar botón
  if (tutorialStep === tutorialSteps.length - 1) {
      nextBtn.textContent = 'Finalizar';
      nextBtn.className = 'tutorial-btn finish';
  }
  else {
      nextBtn.textContent = 'Siguiente';
      nextBtn.className = 'tutorial-btn next';
  }
  
  // Remover highlight anterior
  const prevHighlight = document.querySelector('.tutorial-highlight');
  if (prevHighlight) {
      prevHighlight.classList.remove('tutorial-highlight');
  }
  
  // Posicionar tooltip
  const targetElement = document.querySelector(step.target);
  if (targetElement) {
      targetElement.classList.add('tutorial-highlight');
      positionTooltip(tooltip, arrow, targetElement, step.position);
  }
  
  overlay.style.display = 'block';
}

function positionTooltip(tooltip, arrow, target, position) {
  const targetRect = target.getBoundingClientRect();
  const tooltipRect = tooltip.getBoundingClientRect();
  const margin = 20;
  
  tooltip.style.position = 'fixed';
  arrow.style.display = 'block';
  
  let left, top;
  
  switch (position) {
      case 'top':
          left = targetRect.left + targetRect.width / 2 - tooltipRect.width / 2;
          top = targetRect.top - tooltipRect.height - margin;
          arrow.className = 'tutorial-arrow bottom';
          break;
          
      case 'bottom':
          left = targetRect.left + targetRect.width / 2 - tooltipRect.width / 2;
          top = targetRect.bottom + margin;
          arrow.className = 'tutorial-arrow top';
          break;
          
      case 'left':
          left = targetRect.left - tooltipRect.width - margin;
          top = targetRect.top + targetRect.height / 2 - tooltipRect.height / 2;
          arrow.className = 'tutorial-arrow right';
          break;
          
      case 'right':
          left = targetRect.right + margin;
          top = targetRect.top + targetRect.height / 2 - tooltipRect.height / 2;
          arrow.className = 'tutorial-arrow left';
          break;
  }
  
  // Ajustar si se sale de la pantalla
  const maxLeft = window.innerWidth - tooltipRect.width - 10;
  const maxTop = window.innerHeight - tooltipRect.height - 10;
  
  left = Math.max(10, Math.min(left, maxLeft));
  top = Math.max(10, Math.min(top, maxTop));
  
  tooltip.style.left = left + 'px';
  tooltip.style.top = top + 'px';
}

function repositionTutorial() {
  // Reposicionar solo si el tutorial está activo
  const overlay = document.getElementById('tutorialOverlay');
  if (overlay.style.display === 'block' && tutorialStep < tutorialSteps.length) {
      setTimeout(() => {
          const tooltip = document.getElementById('tutorialTooltip');
          const arrow = document.getElementById('tutorialArrow');
          const step = tutorialSteps[tutorialStep];
          const targetElement = document.querySelector(step.target);
          
          if (targetElement) {
              positionTooltip(tooltip, arrow, targetElement, step.position);
          }
      }, 100); // Pequeño delay para que termine el resize
  }
}

function nextTutorialStep() {
  tutorialStep++;
  showTutorialStep();
}

function skipTutorial() {
  closeTutorial();
}

function closeTutorial() {
  document.getElementById('tutorialOverlay').style.display = 'none';
  
  // Remover highlight
  const highlight = document.querySelector('.tutorial-highlight');
  if (highlight) {
      highlight.classList.remove('tutorial-highlight');
  }
  
  // Remover listeners
  window.removeEventListener('resize', repositionTutorial);
  window.removeEventListener('orientationchange', repositionTutorial);
}


// Función para registrar ubicación GPS 
function registerLocation() {
    if (!currentLat || !currentLng) {
        showNotification('Seleccione una ubicación en el mapa', 'warning');
        return;
    }
    
    const registerBtn = document.getElementById('registerBtn');
    const loading = document.getElementById('registerLoading');
    const btnText = registerBtn.querySelector('span');
    
    registerBtn.disabled = true;
    loading.style.display = 'block';
    btnText.textContent = 'Registrando...';
    
    const locationData = {
        latitud: currentLat,
        longitud: currentLng,
        tipo_ubicacion: 'gps', // IMPORTANTE: Especificar que es GPS
        fuera_territorio: false,
        utm_zona: '18S',
        utm_x: Math.round(279461 + (currentLng + 76.2422) * 111320 * Math.cos(currentLat * Math.PI / 180)),
        utm_y: Math.round(8668512 + (currentLat + 9.9306) * 110540),
        vista_mapa: currentMapView
    };
    
    fetch('{{ route("denuncia_sin_reserva.ubicacion.guardar") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(locationData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const newLocation = {
                id: data.ubicacion_id,
                lat: currentLat,
                lng: currentLng,
                address: data.direccion_completa?.direccion || currentAddress,
                distrito: data.direccion_completa?.distrito,
                provincia: data.direccion_completa?.provincia,
                departamento: data.direccion_completa?.departamento,
                timestamp: new Date(),
                tipo_ubicacion: 'gps', // IMPORTANTE: Marcar como GPS
                coordenadas_ingresadas: true // GPS siempre tiene coordenadas
            };
            
            registeredLocations.push(newLocation);
            addLocationToList(newLocation);
            addLocationMarker(newLocation);
            
            document.getElementById('continueBtn').disabled = false;
            
            const departamento = newLocation.departamento || 'NO DETERMINADO';
            showNotification(`Ubicación GPS registrada en ${departamento}`, 'success');
            
            setTimeout(() => {
                registerBtn.disabled = false;
                loading.style.display = 'none';
                btnText.textContent = 'Registrar Ubicación';
            }, 1000);
            
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error al registrar:', error);
        showNotification('Error al registrar la ubicación: ' + error.message, 'error');
        
        registerBtn.disabled = false;
        loading.style.display = 'none';
        btnText.textContent = 'Registrar Ubicación';
    });
}


// Función para cargar ubicaciones existentes con mejor manejo de coordenadas
function loadExistingLocations() {
    console.log('🔄 Cargando ubicaciones existentes...');
    
    fetch('{{ route("denuncia_sin_reserva.ubicaciones.obtener") }}', {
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
        console.log('📋 Datos recibidos del servidor:', data);
        
        if (data.success && data.ubicaciones) {
            console.log(`📍 Procesando ${data.ubicaciones.length} ubicaciones...`);
            
            data.ubicaciones.forEach((ubicacion, index) => {
                console.log(`🔍 Procesando ubicación ${index + 1}:`, {
                    id: ubicacion.id,
                    latitud: ubicacion.latitud,
                    longitud: ubicacion.longitud,
                    tipo_latitud: typeof ubicacion.latitud,
                    tipo_longitud: typeof ubicacion.longitud,
                    coordenadas_ingresadas: ubicacion.coordenadas_ingresadas,
                    tipo_ubicacion: ubicacion.tipo_ubicacion
                });
                
                // Preservar exactamente los datos como vienen del servidor
                const location = {
                    id: ubicacion.id,
                    lat: ubicacion.latitud, // Mantener null si es null
                    lng: ubicacion.longitud, // Mantener null si es null
                    address: ubicacion.direccion,
                    distrito: ubicacion.distrito,
                    provincia: ubicacion.provincia,
                    departamento: ubicacion.departamento,
                    codigo_postal: ubicacion.codigo_postal,
                    timestamp: new Date(ubicacion.timestamp),
                    tipo_ubicacion: ubicacion.tipo_ubicacion || 'manual',
                    coordenadas_ingresadas: ubicacion.coordenadas_ingresadas || false
                };
                
                console.log(`✅ Ubicación ${index + 1} preparada:`, {
                    id: location.id,
                    lat: location.lat,
                    lng: location.lng,
                    coordenadas_ingresadas: location.coordenadas_ingresadas,
                    tipo: location.tipo_ubicacion
                });
                
                registeredLocations.push(location);
                addLocationToList(location);
                
                // Solo agregar marcador si hay coordenadas válidas
                if (location.lat !== null && location.lng !== null && 
                    !isNaN(location.lat) && !isNaN(location.lng)) {
                    addLocationMarker(location);
                    console.log(`marcador agregado para ubicación ${location.id}`);
                } else {
                    console.log(`Sin marcador para ubicación ${location.id} - coordenadas no válidas`);
                }
            });
            
            if (registeredLocations.length > 0) {
                document.getElementById('continueBtn').disabled = false;
                console.log(` ${registeredLocations.length} ubicaciones cargadas correctamente`);
            }
        } else {
            console.log(' No se encontraron ubicaciones o respuesta no exitosa');
        }
    })
    .catch(error => {
        console.error(' Error cargando ubicaciones:', error);
    });
}


// Función para agregar ubicación a la lista
function addLocationToList(location) {
    console.log('Agregando ubicación a la lista:', {
        id: location.id,
        lat: location.lat,
        lng: location.lng,
        coordenadas_ingresadas: location.coordenadas_ingresadas,
        tipo: location.tipo_ubicacion
    });
    
    const locationsList = document.getElementById('locationsList');
    
    const locationItem = document.createElement('div');
    locationItem.className = 'location-item';
    locationItem.dataset.locationId = location.id;
    
    let addressInfo = '';
    if (location.address && location.address !== 'Dirección no especificada') {
        addressInfo = `<div class="location-address-main">${location.address}</div>`;
    }
    
    let addressDetails = [];
    if (location.distrito) addressDetails.push(`<span class="address-detail">DISTRITO: ${location.distrito}</span>`);
    if (location.provincia) addressDetails.push(`<span class="address-detail">PROVINCIA: ${location.provincia}</span>`);
    if (location.departamento) addressDetails.push(`<span class="address-detail">DEPARTAMENTO: ${location.departamento}</span>`);
    
    const addressDetailsHtml = addressDetails.length > 0 ? 
        `<div class="location-address-details">${addressDetails.join('  ')}</div>` : '';
    
    const tipoIcon = location.tipo_ubicacion === 'manual' ? '📝' : '📍';
    const tipoText = location.tipo_ubicacion === 'manual' ? 'Manual' : 'GPS';

    // Lógica para mostrar coordenadas
    let coordsHtml = '';
    
    console.log('🔍 Determinando mostrar coordenadas:', {
        lat: location.lat,
        lng: location.lng,
        tipo: location.tipo_ubicacion,
        coordenadas_ingresadas: location.coordenadas_ingresadas,
        lat_is_null: location.lat === null,
        lng_is_null: location.lng === null
    });
    
    if (location.tipo_ubicacion === 'manual') {
        // Para ubicaciones manuales: mostrar si fueron ingresadas Y no son null
        if (location.coordenadas_ingresadas && 
            location.lat !== null && location.lng !== null && 
            !isNaN(location.lat) && !isNaN(location.lng)) {
            coordsHtml = `<div class="location-coords">Coordenadas: ${location.lat.toFixed(6)}, ${location.lng.toFixed(6)}</div>`;
            console.log(' Mostrando coordenadas manuales:', location.lat, location.lng);
        } else {
            coordsHtml = `<div class="location-coords">Coordenadas: No especificadas</div>`;
            console.log(' Coordenadas manuales no especificadas');
        }
    } else {
        // Para GPS/búsqueda: siempre mostrar si existen
        if (location.lat !== null && location.lng !== null && 
            !isNaN(location.lat) && !isNaN(location.lng)) {
            coordsHtml = `<div class="location-coords">Coordenadas: ${location.lat.toFixed(6)}, ${location.lng.toFixed(6)}</div>`;
            console.log(' Mostrando coordenadas GPS:', location.lat, location.lng);
        } else {
            coordsHtml = `<div class="location-coords">Coordenadas: Error al obtener</div>`;
            console.log(' Error en coordenadas GPS');
        }
    }
    
    locationItem.innerHTML = `
        <div class="location-header">
            <div class="location-info">
                <div class="location-title">Ubicación Registrada ${tipoIcon}</div>
                ${addressInfo}
                ${addressDetailsHtml}
                ${coordsHtml}
                <div class="location-type">Tipo: ${tipoText}</div>
            </div>
            <button class="delete-btn" onclick="deleteLocation('${location.id}')" title="Eliminar">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd"/>
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                Eliminar
            </button>
        </div>
    `;
    
    locationsList.appendChild(locationItem);
    console.log(' Ubicación agregada al DOM');
}


// Eliminar ubicación
function deleteLocation(locationId) {
  if (!confirm('¿Estás seguro de que deseas eliminar esta ubicación?')) {
      return;
  }
  
  fetch(`{{ route("denuncia_sin_reserva.ubicacion.eliminar", ":id") }}`.replace(':id', locationId), {
      method: 'DELETE',
      headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json'
      }
  })
  .then(response => {
      if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
  })
  .then(data => {
      if (data.success) {
          registeredLocations = registeredLocations.filter(loc => loc.id !== locationId);
          
          const locationItem = document.querySelector(`[data-location-id="${locationId}"]`);
          if (locationItem) {
              locationItem.remove();
          }
          
          const markerIndex = locationMarkers.findIndex(m => m.id === locationId);
          if (markerIndex !== -1) {
              map.removeLayer(locationMarkers[markerIndex].marker);
              locationMarkers.splice(markerIndex, 1);
          }
          
          if (registeredLocations.length === 0) {
              document.getElementById('continueBtn').disabled = true;
          }
          
          showNotification('Ubicación eliminada', 'success');
      } else {
          throw new Error(data.message || 'Error al eliminar');
      }
  })
  .catch(error => {
      console.error('Error al eliminar:', error);
      showNotification('Error al eliminar la ubicación: ' + error.message, 'error');
  });
}


// Continuar al formulario
function continueToForm() {
  if (registeredLocations.length === 0) {
      showNotification('Debe registrar al menos una ubicación antes de continuar', 'warning');
      return;
  }
  
  window.location.href = "{{ route('denuncia_sin_reserva.problema') }}";
}


// Inicializar mapa
function initMap() {
  try {
      map = L.map('map', {
          zoomControl: false,
          attributionControl: false
      }).setView([currentLat, currentLng], userLocationObtained ? 17 : 13); // Zoom 13 para mostrar mejor Huánuco
      
      mapLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 20,
          attribution: 'OpenStreetMap | SIRDAH Huánuco'
      });
      
      satelliteLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
          maxZoom: 20,
          attribution: 'Google Maps Hybrid | SIRDAH Huánuco'
      });
      
      satelliteLayer.addTo(map);
      
      currentMarker = L.marker([currentLat, currentLng], {
          draggable: true,
          icon: L.divIcon({
              className: 'current-marker',
              iconSize: [24, 24],
              iconAnchor: [12, 12]
          })
      }).addTo(map);
      
      currentMarker.on('dragend', function(e) {
          const position = e.target.getLatLng();
          updateLocation(position.lat, position.lng);
      });
      
      map.on('click', function(e) {
          currentMarker.setLatLng([e.latlng.lat, e.latlng.lng]);
          updateLocation(e.latlng.lat, e.latlng.lng);
      });
      
      updateLocation(currentLat, currentLng);
      loadExistingLocations();
      
      console.log('Mapa inicializado correctamente en Huánuco');
      
      // Iniciar tutorial automáticamente
      setTimeout(() => startTutorial(), 1000);
      
  } catch (error) {
      console.error('Error inicializando mapa:', error);
      showNotification('Error al cargar el mapa', 'error');
      hideLoader();
  }
}

// Alternar vista del mapa
function toggleMapView(viewType) {
  const mapViewBtn = document.getElementById('mapViewBtn');
  const satelliteViewBtn = document.getElementById('satelliteViewBtn');
  
  if (viewType === 'map' && currentMapView !== 'map') {
      map.removeLayer(satelliteLayer);
      map.addLayer(mapLayer);
      currentMapView = 'map';
      
      mapViewBtn.classList.add('active');
      satelliteViewBtn.classList.remove('active');
      
      showNotification('Vista de mapa activada', 'info');
      
  } else if (viewType === 'satellite' && currentMapView !== 'satellite') {
      map.removeLayer(mapLayer);
      map.addLayer(satelliteLayer);
      currentMapView = 'satellite';
      
      satelliteViewBtn.classList.add('active');
      mapViewBtn.classList.remove('active');
      
      showNotification('Vista satelital activada', 'info');
  }
}

// Búsqueda con sugerencias
function setupSearchSuggestions() {
  const searchInput = document.getElementById('searchInput');
  const suggestionsContainer = document.getElementById('searchSuggestions');
  
  searchInput.addEventListener('input', function() {
      const query = this.value.trim();
      
      clearTimeout(searchTimeout);
      
      if (query.length < 3) {
          suggestionsContainer.style.display = 'none';
          return;
      }
      
      searchTimeout = setTimeout(() => {
          fetchSearchSuggestions(query);
      }, 300);
  });
  
  // Ocultar sugerencias al hacer clic fuera
  document.addEventListener('click', function(e) {
      if (!e.target.closest('.search-container')) {
          suggestionsContainer.style.display = 'none';
      }
  });
}

// Búsqueda general sin restricciones geográficas
function fetchSearchSuggestions(query) {
  const suggestionsContainer = document.getElementById('searchSuggestions');
  
  // Búsqueda general sin restricciones, solo agregando "Peru" para contexto
  const searchQuery = `${query} Peru`;
  
  fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=5&countrycodes=pe&addressdetails=1`)
      .then(response => response.json())
      .then(data => {
          if (data.length > 0) {
              displaySearchSuggestions(data);
          } else {
              suggestionsContainer.style.display = 'none';
          }
      })
      .catch(error => {
          console.error('Error fetching suggestions:', error);
          suggestionsContainer.style.display = 'none';
      });
}

//mostrar sugerencias
function displaySearchSuggestions(suggestions) {
  const suggestionsContainer = document.getElementById('searchSuggestions');
  
  suggestionsContainer.innerHTML = '';
  
  suggestions.forEach(suggestion => {
      const suggestionElement = document.createElement('div');
      suggestionElement.className = 'search-suggestion';
      
      const title = suggestion.display_name.split(',')[0];
      const address = suggestion.display_name;
      
      suggestionElement.innerHTML = `
          <div class="suggestion-title">${title}</div>
          <div class="suggestion-address">${address}</div>
      `;
      
      suggestionElement.addEventListener('click', () => {
          selectSearchSuggestion(suggestion);
      });
      
      suggestionsContainer.appendChild(suggestionElement);
  });
  
  suggestionsContainer.style.display = 'block';
}

function selectSearchSuggestion(suggestion) {
  const lat = parseFloat(suggestion.lat);
  const lng = parseFloat(suggestion.lon);
  
  document.getElementById('searchInput').value = suggestion.display_name.split(',')[0];
  document.getElementById('searchSuggestions').style.display = 'none';
  
  map.setView([lat, lng], 17);
  currentMarker.setLatLng([lat, lng]);
  updateLocation(lat, lng);
  
  showNotification('Ubicación encontrada', 'success');
}

function updateLocation(lat, lng) {
    currentLat = lat;
    currentLng = lng;
    
    const registerBtn = document.getElementById('registerBtn');
    registerBtn.disabled = false;
    
    getAddressFromCoordinates(lat, lng);
    
    console.log('Ubicación actualizada:', lat, lng);
}

function getAddressFromCoordinates(lat, lng) {
    const popup = document.getElementById('addressPopup');
    const addressText = document.getElementById('addressText');
    
    addressText.textContent = 'Dirección: Cargando...';
    showAddressPopup(lat, lng);
    
    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1&accept-language=es&countrycodes=pe`)
        .then(response => response.json())
        .then(data => {
            if (data && data.display_name) {
                currentAddress = data.display_name;
                addressText.textContent = `Dirección: ${currentAddress}`;
                
                if (data.address && data.address.state) {
                    const departamento = data.address.state.toUpperCase();
                    console.log('Departamento detectado:', departamento);
                    
                    if (departamento !== 'HUÁNUCO' && departamento !== 'HUANUCO') {
                        showNotification(`Ubicación detectada fuera de Huanuco, registre su ubicacion en Huanuco`, 'warning');
                    }
                }
            } else {
                currentAddress = `Coordenadas: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                addressText.textContent = currentAddress;
            }
        })
        .catch(error => {
            console.error('Error obteniendo dirección:', error);
            currentAddress = `Coordenadas: ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            addressText.textContent = currentAddress;
        });
}

// Mostrar popup de dirección
function showAddressPopup(lat, lng) {
  const popup = document.getElementById('addressPopup');
  const point = map.latLngToContainerPoint([lat, lng]);
  
  popup.style.left = (point.x - 100) + 'px';
  popup.style.top = (point.y - 60) + 'px';
  popup.classList.add('show');
  
  setTimeout(() => {
      popup.classList.remove('show');
  }, 3000);
}

// Obtener ubicación actual
function getCurrentLocation() {
  if (!('geolocation' in navigator)) {
      showNotification('Tu navegador no soporta geolocalización', 'error');
      return;
  }
  
  const btn = document.getElementById('geoBtn');
  const loading = document.getElementById('geoLoading');
  const btnText = btn.querySelector('span');
  
  btn.disabled = true;
  loading.style.display = 'block';
  btnText.textContent = 'Obteniendo ubicación...';
  
  const options = {
      enableHighAccuracy: true,
      timeout: 15000,
      maximumAge: 300000
  };
  
  navigator.geolocation.getCurrentPosition(
      function(position) {
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;
          
          map.setView([lat, lng], 17);
          currentMarker.setLatLng([lat, lng]);
          updateLocation(lat, lng);
          
          // Verificar si está en Huánuco
          if (lat >= -11.5 && lat <= -8.5 && lng >= -77.5 && lng <= -74.5) {
              showNotification('Ubicación obtenida correctamente en Huánuco', 'success');
          } else {
              showNotification('Ubicación obtenida correctamente', 'success');
          }
      },
      function(error) {
          console.error('Error de geolocalización:', error);
          let message = 'Error al obtener ubicación';
          
          switch(error.code) {
              case error.PERMISSION_DENIED:
                  message = 'Permiso de ubicación denegado';
                  break;
              case error.POSITION_UNAVAILABLE:
                  message = 'Información de ubicación no disponible';
                  break;
              case error.TIMEOUT:
                  message = 'Tiempo de espera agotado';
                  break;
          }
          
          showNotification(message, 'error');
      },
      options
  );
  
  setTimeout(() => {
      btn.disabled = false;
      loading.style.display = 'none';
      btnText.textContent = 'Localice su ubicación actual';
  }, 3000);
}

// Búsqueda general sin restricciones geográficas
function searchLocation() {
  const query = document.getElementById('searchInput').value.trim();
  if (!query) {
      showNotification('Ingrese una dirección para buscar', 'warning');
      return;
  }
  
  const searchBtn = document.querySelector('.search-btn');
  const originalHTML = searchBtn.innerHTML;
  searchBtn.innerHTML = '<div class="loading" style="display: block;"></div>';
  
  // Búsqueda general sin restricciones, solo agregando "Peru" para contexto
  const searchQuery = `${query} Peru`;
  
  fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=1&countrycodes=pe`)
      .then(response => response.json())
      .then(data => {
          if (data.length > 0) {
              const result = data[0];
              const lat = parseFloat(result.lat);
              const lng = parseFloat(result.lon);
              
              map.setView([lat, lng], 17);
              currentMarker.setLatLng([lat, lng]);
              updateLocation(lat, lng);
              
              showNotification('Ubicación encontrada', 'success');
          } else {
              showNotification('No se encontró la ubicación', 'warning');
          }
      })
      .catch(error => {
          console.error('Error en búsqueda:', error);
          showNotification('Error al buscar la ubicación', 'error');
      })
      .finally(() => {
          searchBtn.innerHTML = originalHTML;
      });
}

// Función para agregar marcador con lógica diferenciada
function addLocationMarker(location) {
    // Para GPS: siempre crear marcador si hay coordenadas
    // Para manual: solo crear marcador si hay coordenadas válidas
    if (!location.lat || !location.lng) {
        console.log('No se creará marcador - coordenadas no disponibles para:', location.tipo_ubicacion);
        return;
    }
    
    const markerClass = location.tipo_ubicacion === 'manual' ? 'manual-marker' : 'registered-marker';
    
    const marker = L.marker([location.lat, location.lng], {
        icon: L.divIcon({
            className: markerClass,
            iconSize: [28, 28],
            iconAnchor: [14, 14]
        })
    }).addTo(map);
    
    const tipoText = location.tipo_ubicacion === 'manual' ? 'Registro Manual' : 'GPS';
    
    // Texto de coordenadas diferenciado por tipo
    let coordsText;
    if (location.tipo_ubicacion === 'manual') {
        coordsText = location.coordenadas_ingresadas ? 
            `${location.lat.toFixed(6)}, ${location.lng.toFixed(6)}` : 
            'Coordenadas no especificadas';
    } else {
        // Para GPS siempre mostrar coordenadas
        coordsText = `${location.lat.toFixed(6)}, ${location.lng.toFixed(6)}`;
    }
    
    marker.bindPopup(`
        <div style="text-align: center; min-width: 200px;">
            <strong>Ubicación #${location.id}</strong><br>
            <small>${location.address || 'Dirección no disponible'}</small><br>
            <small style="font-family: monospace;">${coordsText}</small><br>
            <small style="color: #666;">Tipo: ${tipoText}</small>
        </div>
    `);
    
    locationMarkers.push({
        id: location.id,
        marker: marker
    });
}

// Controles de zoom
function zoomIn() {
  map.zoomIn();
}

function zoomOut() {
  map.zoomOut();
}

// Mostrar notificaciones
function showNotification(message, type = 'info') {
  const notification = document.createElement('div');
  notification.className = `notification ${type}`;
  notification.textContent = message;
  
  document.body.appendChild(notification);
  
  setTimeout(() => {
      notification.remove();
  }, 3000);
}

// Formatear tiempo
function formatTime(date) {
  const hours = date.getHours().toString().padStart(2, '0');
  const minutes = date.getMinutes().toString().padStart(2, '0');
  return `${hours}:${minutes}`;
}

</script>
@endpush
