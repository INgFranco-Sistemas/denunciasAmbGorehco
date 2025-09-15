@extends('layouts.app')
@section('title', 'Describa al Denunciado - SIRDAH')
<link rel="stylesheet" href="{{ asset('css/denuncia-sin-reserva/describa-denunciado.css') }}">

  @section('content')
  <!-- Header -->
  <header class=" bg-emerald-600 mb-1 px-2 py-1 ">
      <div class="container mx-2 px-4 py-2">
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
  <div class="nav-bar">
      <div class="nav-icon">
          <svg width="28" height="25" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
          </svg>
      </div>
      <!-- icono de navegacion presunto responsable-->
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
          <h2>Describa al denunciado</h2>
          <p>Proporcione información detallada sobre la persona natural o jurídica que considera responsable del problema ambiental denunciado.</p>
      </div>
      
      <!-- Content Area -->
      <div class="content-area">
          <div class="form-container">
              <h1 class="form-title">Describa al denunciado</h1>
              
              <form id="describaDenunciadoForm">
                  <div class="form-group">
                      <label for="nombres" class="form-label">
                          Nombres de la persona natural o jurídica <span class="required">*</span>
                      </label>
                      <input 
                          type="text" 
                          id="nombres" 
                          name="nombres" 
                          class="form-input" 
                          placeholder="Ingrese los nombres"
                          required
                      />
                  </div>
                  
                  <div class="form-group">
                      <label for="detalle" class="form-label">
                          Detalle de la persona natural o jurídica <span class="required">*</span>
                      </label>
                      <textarea 
                          id="detalle" 
                          name="detalle" 
                          class="form-textarea" 
                          placeholder="Proporcione detalles adicionales sobre la persona o empresa"
                          required
                      ></textarea>
                  </div>
                  
                  <div class="required-note">
                      Campos obligatorios <span class="required">*</span>
                  </div>
              </form>
              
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
  const nombresInput = document.getElementById('nombres');
  const detalleInput = document.getElementById('detalle');
  const continueBtn = document.getElementById('continueBtn');

  // Validar campos y habilitar botón
  function validateForm() {
      const nombres = nombresInput.value.trim();
      const detalle = detalleInput.value.trim();
      
      // Añadir logs para depuración
      console.log('Validando formulario:');
      console.log('  Nombres:', nombres, 'Longitud:', nombres.length);
      console.log('  Detalle:', detalle, 'Longitud:', detalle.length);

      if (nombres.length >= 3 && detalle.length >= 10) {
          continueBtn.disabled = false;
          console.log('  Botón "Continuar" habilitado.');
      } else {
          continueBtn.disabled = true;
          console.log('  Botón "Continuar" deshabilitado.');
      }
  }

  // Event listeners para validación
  nombresInput.addEventListener('input', validateForm);
  detalleInput.addEventListener('input', validateForm);

  // Continuar al siguiente paso
  function continueToNext() {
      const nombres = nombresInput.value.trim();
      const detalle = detalleInput.value.trim();
      
      // Re-validar antes de enviar por si acaso
      if (nombres.length < 3) {
          alert('Los nombres deben tener al menos 3 caracteres');
          return;
      }
      
      if (detalle.length < 10) {
          alert('El detalle debe tener al menos 10 caracteres');
          return;
      }
      
      continueBtn.disabled = true; // Deshabilitar para evitar doble clic
      console.log('Intentando enviar datos:', { nombres, detalle });
      
      // Enviar datos
      fetch('{{ route("denuncia_sin_reserva.describa_denunciado.guardar") }}', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Accept': 'application/json'
          },
          body: JSON.stringify({
              nombres: nombres,
              detalle: detalle,
              seccion: 'describa_denunciado'
          })
      })
      .then(response => {
          if (!response.ok) {
              // Si la respuesta no es OK (ej. 4xx, 5xx), lanzar un error
              return response.json().then(err => { throw new Error(err.message || 'Error en la respuesta del servidor'); });
          }
          return response.json();
      })
      .then(data => {
          if (data.success) {
              console.log('Datos guardados exitosamente, redirigiendo a:', data.next_step);
              window.location.href = data.next_step;
          } else {
              // Esto debería ser capturado por el .catch si response.ok es false
              // Pero es una doble verificación si el backend envía success: false con status 200
              throw new Error(data.message || 'Error desconocido al guardar');
          }
      })
      .catch(error => {
          console.error('Error al guardar:', error);
          alert('Error al guardar: ' + error.message);
          continueBtn.disabled = false; // Re-habilitar el botón en caso de error
      });
  }

  // Cargar datos existentes
  document.addEventListener('DOMContentLoaded', function() {
      fetch('{{ route("denuncia_sin_reserva.datos") }}', { // Obtener todos los datos relevantes de la sesión
          method: 'GET',
          headers: {
              'Accept': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
      })
      .then(response => response.json())
      .then(data => {
          console.log('📦 Datos cargados en describa-denunciado:', data);

          const denunciadoData = data.denuncia_data?.denunciado;
          const describaDenunciadoData = data.denuncia_data?.describa_denunciado;
  
          // Determinar si esta sección debería tener datos basándose en las elecciones previas
          const shouldHaveData = (denunciadoData?.identifico_causante === 'si' && denunciadoData?.conoce_dni_ruc === 'no');

          if (shouldHaveData && describaDenunciadoData) {
              if (describaDenunciadoData.nombres) {
                  nombresInput.value = describaDenunciadoData.nombres;
              }
              if (describaDenunciadoData.detalle) {
                  detalleInput.value = describaDenunciadoData.detalle;
              }
              validateForm();
          } else {
              // Limpiar campos si las condiciones no se cumplen o no existen datos
              nombresInput.value = '';
              detalleInput.value = '';
              validateForm(); // Deshabilitar el botón si los campos están vacíos
              console.log('🧹 Campos de describa-denunciado limpiados o no cargados debido a la lógica de navegación.');
          }
      })
      .catch(error => {
          console.error('Error cargando datos en describa-denunciado:', error);
          // Asegurar que los campos se limpien en caso de error
          nombresInput.value = '';
          detalleInput.value = '';
          validateForm();
      });
  });
  </script>
  @endpush
