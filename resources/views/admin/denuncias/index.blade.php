@extends('layouts.admin')

@section('title', 'Gestión de Denuncias')

@section('content')
<div class="space-y-6">
      <!---Header --->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Gestión de Denuncias</h1>
                <p class="text-gray-600 mt-1">Administra todas las denuncias ambientales del sistema</p>
            </div>
        </div>
    </div>

      <!---Filtros --->
    <div class="bg-white rounded-lg shadow p-6">
        <form method="GET" action="{{ route('admin.denuncias') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipo</label>
                <select name="tipo" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
                    <option value="">Todos</option>
                    <option value="anonima" {{ request('tipo') === 'anonima' ? 'selected' : '' }}>Anónima</option>
                    <option value="sin_reserva" {{ request('tipo') === 'sin_reserva' ? 'selected' : '' }}>Sin Reserva</option>
                </select>
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Desde</label>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hasta</label>
                <input type="date" name="fecha_hasta" value="{{ request('fecha_hasta') }}" 
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                <div class="flex">
                    <input type="text" name="buscar" value="{{ request('buscar') }}" 
                           placeholder="Código, descripción..." 
                           class="flex-1 border border-gray-300 rounded-l-md px-3 py-2 text-sm">
                    <button type="submit" 
                            class="bg-emerald-600 text-white px-4 py-2 rounded-r-md hover:bg-emerald-700 text-sm">
                        Buscar
                    </button>
                </div>
            </div>
        </form>
    </div>

     <!---Tabla de Denuncias --->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Denunciante</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Problema</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($denuncias as $denuncia)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $denuncia->codigo_denuncia }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $denuncia->tipo_denuncia === 'anonima' ? 'bg-gray-100 text-gray-800' : 'bg-emerald-100 text-emerald-800' }}">
                                {{ $denuncia->tipo_denuncia === 'anonima' ? 'Anónima' : 'Sin Reserva' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($denuncia->tipo_denuncia === 'anonima')
                                <span class="text-gray-500">Anónimo</span>
                            @else
                                @php
                                    $representante = $denuncia->denunciantes->where('es_representante', true)->first();
                                @endphp
                                @if($representante)
                                    {{ $representante->nombres }} {{ $representante->apellido_paterno }}
                                @else
                                    <span class="text-gray-500">Sin representante</span>
                                @endif
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                            {{ Str::limit($denuncia->descripcion_problema ?? 'Sin descripción', 50) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $denuncia->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $estado = $denuncia->estado ?? 'registrada';
                                $estadoClasses = [
                                    'registrada' => 'bg-yellow-100 text-yellow-800',
                                    'en_proceso' => 'bg-blue-100 text-blue-800',
                                    'recibida' => 'bg-green-100 text-green-800'
                                ];
                                $estadoTextos = [
                                    'registrada' => 'Registrada',
                                    'en_proceso' => 'En Proceso',
                                    'recibida' => 'Recibida'
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $estadoClasses[$estado] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $estadoTextos[$estado] ?? 'Sin Estado' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.denuncias.descargar_pdf', $denuncia->id) }}" 
                                   class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500"
                                   title="Descargar PDF de la denuncia">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    PDF
                                </a>
                                
                                @if($denuncia->archivos && $denuncia->archivos->count() > 0)
                                    <a href="{{ route('admin.denuncias.descargar_medios', $denuncia->id) }}" 
                                       class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                       title="Descargar medios probatorios ({{ $denuncia->archivos->count() }} archivos)">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        Medios
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 border border-gray-300 text-xs font-medium rounded-md text-gray-400 bg-gray-100 cursor-not-allowed"
                                          title="No hay medios probatorios">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        Sin medios
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="text-lg font-medium">No se encontraron denuncias</p>
                                <p class="text-sm">Intenta ajustar los filtros de búsqueda</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($denuncias->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $denuncias->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
