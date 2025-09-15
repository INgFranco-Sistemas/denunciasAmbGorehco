@extends('layouts.app')

@section('title', 'Consulta de Denuncias Ambientales')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <!-- Header -->
<header class="fixed top-0 left-0 w-full z-50 bg-emerald-600  mb-1 px-2 py-1 ">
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

    <div class="container mx-auto py-8 px-4 pt-20">
        <!-- Título principal con botón regresar -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-4 relative">
                <h1 class="text-3xl font-bold text-emerald-600">Buscador de Denuncias Ambientales</h1>
                <div class="relative">
                    <i class="fas fa-search text-4xl text-emerald-600"></i>
                    <div class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-file-alt text-white text-xs"></i>
                    </div>
                </div>
                <!-- Botón regresar en la esquina superior derecha -->
                <div class="absolute right-0 top-0">
                    <button onclick="window.history.back()" 
                            class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2 rounded-md flex items-center gap-2 transition-colors font-medium">
                        <i class="fas fa-arrow-left"></i>
                        Regresar
                    </button>
                </div>
            </div>
            <p class="text-gray-600 max-w-4xl mx-auto">
                Esta herramienta permite la búsqueda de denuncias ambientales. 
                Los/as denunciantes o ciudadanos/as en general pueden utilizar el buscador con las siguientes opciones:
            </p>
        </div>

        <!-- Formulario de búsqueda -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="form-container">
                <div class="flex items-center gap-2 mb-6">
                    <i class="fas fa-search text-lg"></i>
                    <h2 class="text-xl font-semibold">Opciones de Búsqueda</h2>
                </div>

                <form id="form-busqueda">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    
                    <!-- Tipo de búsqueda -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="flex items-center">
                            <input type="radio" id="codigo" name="tipo_busqueda" value="codigo" class="mr-2" checked>
                            <label for="codigo" class="cursor-pointer">Código de denuncia</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="ubicacion" name="tipo_busqueda" value="ubicacion" class="mr-2">
                            <label for="ubicacion" class="cursor-pointer">Ubicación</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" id="palabra" name="tipo_busqueda" value="palabra" class="mr-2">
                            <label for="palabra" class="cursor-pointer">Palabra clave</label>
                        </div>
                    </div>

                    <!-- Campos de búsqueda -->
                    <div class="space-y-4 mb-6">
                        <!-- Campo código -->
                        <div id="campo-codigo" class="campo-busqueda">
                            <label for="codigo-input" class="form-label">
                                Código de denuncia
                            </label>
                            <input type="text" 
                                   id="codigo-input" 
                                   name="codigo_denuncia"
                                   placeholder="(ejemplo: 0001-2025-SIRDAH)"
                                   class="form-input">
                        </div>

                        <!-- Campos ubicación -->
                        <div id="campo-ubicacion" class="campo-busqueda hidden">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="departamento" class="form-label">
                                        Departamento
                                    </label>
                                    <select id="departamento" 
                                            name="departamento" 
                                            class="form-select"
                                            style="border: 2px solid #059669;">
                                        <option value="HUÁNUCO" selected>HUÁNUCO</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="provincia" class="form-label">
                                        Provincia
                                    </label>
                                    <select id="provincia" 
                                            name="provincia" 
                                            class="form-select"
                                            style="border: 2px solid #059669;">
                                        <option value="">--- Provincia ---</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="distrito" class="form-label">
                                        Distrito
                                    </label>
                                    <select id="distrito" 
                                            name="distrito" 
                                            class="form-select" 
                                            disabled
                                            style="border: 2px solid #059669;">
                                        <option value="">--- Distrito ---</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Campo palabra clave -->
                        <div id="campo-palabra" class="campo-busqueda hidden">
                            <label for="palabra-input" class="form-label">
                                Palabra clave
                            </label>
                            <input type="text" 
                                   id="palabra-input" 
                                   name="palabra_clave"
                                   placeholder="(ejemplo: Contaminación)"
                                   class="form-input">
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex gap-3 justify-center">
                        <button type="submit" 
                                id="btn-buscar"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-md flex items-center gap-2 transition-colors font-medium">
                            <i class="fas fa-search mr-2"></i>
                            Buscar
                        </button>
                        <button type="button" 
                                id="btn-limpiar"
                                class="btn btn-secondary">
                            Limpiar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Área de resultados -->
        <div id="resultados-container" class="max-w-6xl mx-auto hidden">
            <div class="form-container">
                <div id="mensaje-paginacion" class="text-sm text-gray-700 mb-6"></div>
                <div id="lista-resultados"></div>
                <div id="paginacion-container" class="mt-6"></div>
            </div>
        </div>

        <!-- Mensaje sin resultados -->
        <div id="sin-resultados" class="max-w-4xl mx-auto text-center py-8 hidden">
            <div class="form-container">
                <i class="fas fa-file-alt text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">No se encontraron denuncias que coincidan con los criterios de búsqueda.</p>
            </div>
        </div>

        <!-- Información adicional -->
        <div class="max-w-4xl mx-auto mt-8">
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-6">
                <h3 class="font-bold text-emerald-800 mb-3">Recuerda:</h3>
                <ul class="text-sm text-emerald-700 space-y-2">
                    <li>• Cuando realizas una denuncia ambiental, el SIRDAH le asignará un código de denuncia con el cual puedes consultar algunos datos sobre la denuncia a través de esta plataforma.</li>
                    <li>• Si no cuentas con un código de denuncia puedes realizar la búsqueda por la ubicación (departamento, provincia, distrito) o palabra clave (actividad productiva o extractiva, acción contaminante, componente ambiental afectado, persona natural o jurídica denunciado).</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="loading-overlay" class="modal hidden">
    <div class="modal-content text-center">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-600 mx-auto mb-4"></div>
        <span>Buscando denuncias...</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Script de búsqueda iniciado');
    
    // Elementos del DOM
    const formBusqueda = document.getElementById('form-busqueda');
    const radioButtons = document.querySelectorAll('input[name="tipo_busqueda"]');
    const camposBusqueda = document.querySelectorAll('.campo-busqueda');
    const btnLimpiar = document.getElementById('btn-limpiar');
    const resultadosContainer = document.getElementById('resultados-container');
    const sinResultados = document.getElementById('sin-resultados');
    const loadingOverlay = document.getElementById('loading-overlay');
    const listaResultados = document.getElementById('lista-resultados');
    const mensajePaginacion = document.getElementById('mensaje-paginacion');
    const paginacionContainer = document.getElementById('paginacion-container');
    
    // Selectores de ubicación
    const selectDepartamento = document.getElementById('departamento');
    const selectProvincia = document.getElementById('provincia');
    const selectDistrito = document.getElementById('distrito');

    console.log('✅ Elementos DOM encontrados:', {
        formBusqueda: !!formBusqueda,
        radioButtons: radioButtons.length,
        camposBusqueda: camposBusqueda.length
    });

    // Manejar cambio de tipo de búsqueda
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            console.log('📻 Radio cambiado a:', this.value);
            
            // Limpiar búsqueda anterior al cambiar opción
            limpiarResultadosAnteriores();
            
            mostrarCampoBusqueda(this.value);
            
            // Si se selecciona ubicación, cargar provincias de Huánuco por defecto
            if (this.value === 'ubicacion') {
                cargarProvinciasHuanuco();
            }
        });
    });

    // Manejar cambios en selectores de ubicación
    selectDepartamento.addEventListener('change', function() {
        console.log('🏛️ Departamento seleccionado:', this.value);
        cargarProvincias(this.value);
    });

    selectProvincia.addEventListener('change', function() {
        console.log('🏘️ Provincia seleccionada:', this.value);
        cargarDistritos(selectDepartamento.value, this.value);
    });

    // Manejar envío del formulario
    formBusqueda.addEventListener('submit', function(e) {
        e.preventDefault();
        console.log('📝 Formulario enviado');
        realizarBusqueda(); // Inicia la búsqueda en la página 1
    });

    // Manejar botón limpiar
    btnLimpiar.addEventListener('click', function() {
        console.log('🧹 Limpiando formulario');
        limpiarFormulario();
    });

    // NUEVA FUNCIÓN: Limpiar resultados anteriores
    function limpiarResultadosAnteriores() {
        console.log('🧹 Limpiando resultados anteriores');
        resultadosContainer.classList.add('hidden');
        sinResultados.classList.add('hidden');
        loadingOverlay.classList.add('hidden');
        listaResultados.innerHTML = ''; // Limpiar la lista de resultados
        paginacionContainer.innerHTML = ''; // Limpiar la paginación
        paginacionContainer.classList.add('hidden'); // Ocultar el contenedor de paginación
        mensajePaginacion.textContent = ''; // Limpiar el mensaje de paginación
    }

    // NUEVA FUNCIÓN: Cargar provincias de Huánuco por defecto
    function cargarProvinciasHuanuco() {
        console.log('🏛️ Cargando provincias de Huánuco por defecto');
        
        // Si Huánuco está seleccionado, cargar sus provincias
        if (selectDepartamento.value === 'HUÁNUCO' || selectDepartamento.value === 'Huánuco') {
            cargarProvincias(selectDepartamento.value);
        }
    }

    // Funciones existentes
    function mostrarCampoBusqueda(tipo) {
        console.log('👁️ Mostrando campo:', tipo);
        
        camposBusqueda.forEach(campo => {
            campo.classList.add('hidden');
        });
        
        const campoActivo = document.getElementById(`campo-${tipo}`);
        if (campoActivo) {
            campoActivo.classList.remove('hidden');
            console.log('✅ Campo mostrado:', tipo);
        } else {
            console.error('❌ Campo no encontrado:', `campo-${tipo}`);
        }
    }

    function cargarProvincias(departamento) {
        if (!departamento) {
            selectProvincia.innerHTML = '<option value="">--- Provincia ---</option>';
            selectProvincia.disabled = true;
            selectDistrito.innerHTML = '<option value="">--- Distrito ---</option>';
            selectDistrito.disabled = true;
            return;
        }

        console.log('🔄 Cargando provincias para:', departamento);

        fetch('{{ route("consulta_denuncias.provincias") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ departamento: departamento })
        })
        .then(response => {
            console.log('📡 Respuesta provincias:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📊 Datos provincias:', data);
            selectProvincia.innerHTML = '<option value="">--- Provincia ---</option>';
            if (data.success && data.data.length > 0) {
                data.data.forEach(provincia => {
                    selectProvincia.innerHTML += `<option value="${provincia}">${provincia}</option>`;
                });
                selectProvincia.disabled = false;
                console.log('✅ Provincias cargadas:', data.data.length);
            } else {
                console.log('ℹ️ No se encontraron provincias para:', departamento);
            }
            
            selectDistrito.innerHTML = '<option value="">--- Distrito ---</option>';
            selectDistrito.disabled = true;
        })
        .catch(error => {
            console.error('❌ Error cargando provincias:', error);
        });
    }

    function cargarDistritos(departamento, provincia) {
        if (!departamento || !provincia) {
            selectDistrito.innerHTML = '<option value="">--- Distrito ---</option>';
            selectDistrito.disabled = true;
            return;
        }

        console.log('🔄 Cargando distritos para:', departamento, provincia);

        fetch('{{ route("consulta_denuncias.distritos") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ 
                departamento: departamento,
                provincia: provincia 
            })
        })
        .then(response => {
            console.log('📡 Respuesta distritos:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📊 Datos distritos:', data);
            selectDistrito.innerHTML = '<option value="">--- Distrito ---</option>';
            if (data.success && data.data.length > 0) {
                data.data.forEach(distrito => {
                    selectDistrito.innerHTML += `<option value="${distrito}">${distrito}</option>`;
                });
                selectDistrito.disabled = false;
                console.log('✅ Distritos cargados:', data.data.length);
            } else {
                console.log('ℹ️ No se encontraron distritos para:', provincia);
            }
        })
        .catch(error => {
            console.error('❌ Error cargando distritos:', error);
        });
    }

    function realizarBusqueda(page = 1) { // Añade el parámetro 'page'
        const formData = new FormData(formBusqueda);
        formData.append('page', page); // Añade la página actual al FormData
        
        // Validar que se haya ingresado algún criterio de búsqueda
        const tipoBusqueda = formData.get('tipo_busqueda');
        let tieneCriterio = false;
        
        console.log('🔍 Tipo de búsqueda:', tipoBusqueda);
        
        switch(tipoBusqueda) {
            case 'codigo':
                tieneCriterio = formData.get('codigo_denuncia')?.trim();
                console.log('📋 Código ingresado:', tieneCriterio);
                break;
            case 'ubicacion':
                tieneCriterio = formData.get('departamento') || formData.get('provincia') || formData.get('distrito');
                console.log('📍 Ubicación seleccionada:', {
                    departamento: formData.get('departamento'),
                    provincia: formData.get('provincia'),
                    distrito: formData.get('distrito')
                });
                break;
            case 'palabra':
                tieneCriterio = formData.get('palabra_clave')?.trim();
                console.log('🔤 Palabra clave:', tieneCriterio);
                break;
        }
        
        if (!tieneCriterio && page === 1) { // Solo alerta si es la primera búsqueda y no hay criterio
            alert('Por favor, ingrese un criterio de búsqueda');
            return;
        }
        
        // Mostrar loading
        console.log('⏳ Mostrando loading...');
        loadingOverlay.classList.remove('hidden');
        resultadosContainer.classList.add('hidden');
        sinResultados.classList.add('hidden');
        paginacionContainer.classList.add('hidden'); // Ocultar paginación mientras carga

        console.log('📤 Enviando búsqueda...');
        fetch('{{ route("consulta_denuncias.buscar") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            console.log('📡 Respuesta búsqueda:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📊 Datos búsqueda:', data);
            loadingOverlay.classList.add('hidden');
            
            if (data.success) {
                if (data.data.length > 0) {
                    console.log('✅ Resultados encontrados:', data.data.length);
                    mostrarResultados(data.data, data.pagination);
                    renderPagination(data.pagination); // Renderizar paginación
                } else {
                    console.log('ℹ️ Sin resultados');
                    sinResultados.classList.remove('hidden');
                    listaResultados.innerHTML = ''; // Asegurarse de limpiar resultados anteriores
                    mensajePaginacion.textContent = ''; // Limpiar mensaje de paginación
                }
            } else {
                console.error('❌ Error en búsqueda:', data.message);
                alert('Error en la búsqueda: ' + data.message);
                sinResultados.classList.remove('hidden'); // Mostrar mensaje de sin resultados o error
                listaResultados.innerHTML = '';
                mensajePaginacion.textContent = '';
            }
        })
        .catch(error => {
            loadingOverlay.classList.add('hidden');
            console.error('❌ Error de red:', error);
            alert('Error al realizar la búsqueda');
            sinResultados.classList.remove('hidden'); // Mostrar mensaje de sin resultados o error
            listaResultados.innerHTML = '';
            mensajePaginacion.textContent = '';
        });
    }

    function mostrarResultados(denuncias, pagination) {
        
        console.log('📋 Mostrando resultados:', denuncias.length);
        
        // Actualizar mensaje de paginación
        mensajePaginacion.textContent = `Mostrando del ${pagination.from} al ${pagination.to} de ${pagination.total} denuncias encontradas`;
        
        // Generar HTML de resultados con el formato exacto de la imagen
        let html = '';
        denuncias.forEach(denuncia => {
            html += `
            <div class="mb-6 pb-4 border-b border-gray-200 last:border-b-0">
                <h3 class="text-xl font-bold text-emerald-600 mb-2">${denuncia.codigo}</h3>
                
                <div class="mb-2">
                    <span class="font-semibold text-gray-700">Registro:</span>
                    <span class="text-gray-600">${denuncia.fecha_registro}</span>
                </div>
                
                <div class="mb-2">
                    <span class="font-semibold text-gray-700">Ubigeo:</span>
                    <span class="text-gray-600">${denuncia.ubicacion}</span>
                </div>
                
                <div class="mb-3">
                    <span class="font-semibold text-gray-700">Hecho reportado:</span>
                    <span class="text-gray-600">${denuncia.descripcion}</span>
                </div>
                
                
            </div>
        `;
        });
        
        listaResultados.innerHTML = html;
        resultadosContainer.classList.remove('hidden');
        console.log('✅ Resultados mostrados');
    }

    function renderPagination(pagination) {
        paginacionContainer.innerHTML = ''; // Limpiar paginación anterior

        if (pagination.last_page <= 1) {
            paginacionContainer.classList.add('hidden');
            return; // No mostrar paginación si solo hay una página
        }

        let html = `
            <nav class="flex justify-center items-center space-x-2">
                <button type="button" class="btn-pagination ${pagination.current_page === 1 ? 'disabled' : ''}" data-page="${pagination.current_page - 1}" ${pagination.current_page === 1 ? 'disabled' : ''}>
                    Anterior
                </button>
        `;

        // Lógica para mostrar los números de página
        const maxPagesToShow = 5; // Cantidad máxima de números de página visibles
        let startPage, endPage;

        if (pagination.last_page <= maxPagesToShow) {
            // Mostrar todas las páginas si son pocas
            startPage = 1;
            endPage = pagination.last_page;
        } else {
            // Calcular el rango de páginas a mostrar
            const pagesBefore = Math.floor(maxPagesToShow / 2); // 2 páginas antes de la actual
            const pagesAfter = maxPagesToShow - 1 - pagesBefore; // 2 páginas después de la actual

            startPage = pagination.current_page - pagesBefore;
            endPage = pagination.current_page + pagesAfter;

            if (startPage < 1) {
                endPage += (1 - startPage);
                startPage = 1;
            }

            if (endPage > pagination.last_page) {
                startPage -= (endPage - pagination.last_page);
                endPage = pagination.last_page;
            }

            // Asegurarse de que startPage no sea menor que 1 después de los ajustes
            if (startPage < 1) {
                startPage = 1;
            }
        }

        // Mostrar el primer número de página y elipsis si es necesario
        if (startPage > 1) {
            html += `<button type="button" class="btn-pagination-text" data-page="1">1</button>`;
            if (startPage > 2) {
                html += `<span class="px-2 py-1 text-gray-600">...</span>`;
            }
        }

        // Mostrar los números de página dentro del rango calculado
        for (let i = startPage; i <= endPage; i++) {
            html += `
                <button type="button" class="${i === pagination.current_page ? 'btn-pagination active' : 'btn-pagination-text'}" data-page="${i}">
                    ${i}
                </button>
            `;
        }

        // Mostrar elipsis y el último número de página si es necesario
        if (endPage < pagination.last_page) {
            if (endPage < pagination.last_page - 1) {
                html += `<span class="px-2 py-1 text-gray-600">...</span>`;
            }
            html += `<button type="button" class="btn-pagination-text" data-page="${pagination.last_page}">${pagination.last_page}</button>`;
        }

        html += `
                <button type="button" class="btn-pagination ${pagination.current_page === pagination.last_page ? 'disabled' : ''}" data-page="${pagination.current_page + 1}" ${pagination.current_page === pagination.last_page ? 'disabled' : ''}>
                    Siguiente
                </button>
            </nav>
        `;

        paginacionContainer.innerHTML = html;
        paginacionContainer.classList.remove('hidden'); // Asegurarse de que el contenedor sea visible

        // Añadir event listeners a los nuevos botones de paginación
        paginacionContainer.querySelectorAll('.btn-pagination, .btn-pagination-text').forEach(button => {
            button.addEventListener('click', function() {
                const page = parseInt(this.dataset.page);
                if (!isNaN(page) && !this.disabled) {
                    realizarBusqueda(page);
                }
            });
        });
    }

    function limpiarFormulario() {
        formBusqueda.reset();
        
        // Mantener Huánuco seleccionado
        selectDepartamento.value = 'HUÁNUCO';
        
        // Resetear selectores de ubicación
        selectProvincia.innerHTML = '<option value="">--- Provincia ---</option>';
        selectProvincia.disabled = false;
        selectDistrito.innerHTML = '<option value="">--- Distrito ---</option>';
        selectDistrito.disabled = true;
        
        // Cargar provincias de Huánuco nuevamente
        cargarProvincias('HUÁNUCO');
        
        // Mostrar campo por defecto
        mostrarCampoBusqueda('codigo');
        
        // Ocultar y limpiar resultados
        limpiarResultadosAnteriores();
        
        console.log('🧹 Formulario limpiado');
    }

    // Inicializar
    console.log('🎯 Inicializando...');
    mostrarCampoBusqueda('codigo');

    // Cargar provincias de Huánuco automáticamente al inicializar
    console.log('🏛️ Cargando provincias de Huánuco automáticamente...');
    setTimeout(() => {
        cargarProvincias('HUÁNUCO');
    }, 100);

    // Eliminar la inyección de estilos CSS, ya que ahora están en app.blade.php
    // const style = document.createElement('style');
    // style.innerHTML = `...`;
    // document.head.appendChild(style);

    console.log('✅ Inicialización completa');
});
</script>
@endpush
