<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Denuncia;

class ConsultaDenunciasController extends Controller
{
    /**
     * Datos completos de Huánuco (provincias y distritos)
     */
    private function getUbicacionesHuanuco()
    {
        return [
            'HUÁNUCO' => [
                'AMARILIS', 'CHINCHAO', 'CHURUBAMBA', 'HUÁNUCO', 'MARGOS', 
                'PILLCO MARCA', 'QUISQUI', 'SAN FRANCISCO DE CAYRAN', 
                'SAN PEDRO DE CHAULAN', 'SANTA MARÍA DEL VALLE', 'YARUMAYO'
            ],
            'AMBO' => [
                'AMBO', 'CAYNA', 'COLPAS', 'CONCHAMARCA', 'HUACAR', 'SAN FRANCISCO', 'SAN RAFAEL', 'TOMAY KICHWA'
            ],
            'DOS DE MAYO' => [
                'LA UNIÓN', 'CHUQUIS', 'MARÍAS', 'PACHAS', 'QUIVILLA', 'RIPAN', 'SHUNQUI', 'SILLAPATA', 'YANAS'
            ],
            'HUACAYBAMBA' => [
                'HUACAYBAMBA', 'CANCHABAMBA', 'COCHABAMBA', 'PINRA'
            ],
            'HUAMALÍES' => [
                'LLATA', 'ARANCAY', 'CHAVÍN DE PARIARCA', 'JACAS GRANDE', 'JIRCAN', 'MIRAFLORES', 'MONZÓN', 'PUNCHAO', 'PUÑOS', 'SINGA', 'TANTAMAYO'
            ],
            'LEONCIO PRADO' => [
                'RUPA-RUPA', 'DANIEL ALOMÍAS ROBLES', 'HERMILIO VALDIZÁN', 'JOSÉ CRESPO Y CASTILLO', 'LUYANDO', 'MARIANO DAMASO BERAUN'
            ],
            'MARAÑÓN' => [
                'HUACRACHUCO', 'CHOLON', 'SAN BUENAVENTURA'
            ],
            'PACHITEA' => [
                'PANAO', 'CHAGLLA', 'MOLINO', 'UMARI'
            ],
            'PUERTO INCA' => [
                'PUERTO INCA', 'CODO DEL POZUZO', 'HONORIA', 'TOURNAVISTA', 'YUYAPICHIS'
            ],
            'LAURICOCHA' => [
                'JESÚS', 'BAÑOS', 'JIVIA', 'QUEROPALCA', 'RONDOS', 'SAN FRANCISCO DE ASÍS', 'SAN MIGUEL DE CAURI'
            ],
            'YAROWILCA' => [
                'CHAVINILLO', 'CAHUAC', 'CHACABAMBA', 'APARICIO POMARES', 'JACAS CHICO', 'OBAS', 'PAMPAMARCA'
            ]
        ];
    }

    /**
     * Mostrar la página de consulta de denuncias
     */
    public function index()
    {
        // Solo devolver Huánuco como departamento
        $ubicaciones = [
            'departamentos' => ['HUÁNUCO']
        ];
        
        return view('sirdah.consulta.consulta-denuncias', compact('ubicaciones'));
    }

    /**
     * Buscar denuncias según los criterios especificados
     */
    public function buscar(Request $request)
    {
        try {
            Log::info('Iniciando búsqueda de denuncias', $request->all());

            $validated = $request->validate([
                'tipo_busqueda' => 'required|in:codigo,ubicacion,palabra',
                'codigo_denuncia' => 'nullable|string|max:50',
                'departamento' => 'nullable|string|max:100',
                'provincia' => 'nullable|string|max:100',
                'distrito' => 'nullable|string|max:100',
                'palabra_clave' => 'nullable|string|max:255',
                'page' => 'nullable|integer|min:1'
            ]);

            // Modificar la carga eager de 'ubicaciones' para que solo incluya las que coinciden con la búsqueda
            $query = Denuncia::with(['ubicaciones' => function($q) use ($validated) {
                                
                                $q->whereRaw('UPPER(departamento) = ?', ['HUÁNUCO']);

                                if (!empty($validated['provincia'])) {
                                    $q->whereRaw('UPPER(provincia) = ?', [strtoupper(trim($validated['provincia']))]);
                                }

                                if (!empty($validated['distrito'])) {
                                    $q->whereRaw('UPPER(distrito) = ?', [strtoupper(trim($validated['distrito']))]);
                                }
                            }, 'presuntoResponsable', 'denunciantes'])
                            ->orderBy('created_at', 'desc');

            // Aplicar filtros según el tipo de búsqueda
            switch ($validated['tipo_busqueda']) {
                case 'codigo':
                    if (!empty($validated['codigo_denuncia'])) {
                        $query->where('codigo_denuncia', 'like', '%' . $validated['codigo_denuncia'] . '%');
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Debe ingresar un código de denuncia'
                        ], 400);
                    }
                    break;

                case 'ubicacion':
                    $query->whereHas('ubicaciones', function($q) use ($validated) {
                        // Asegurar que el departamento siempre sea HUÁNUCO y la comparación sea insensible a mayúsculas/minúsculas
                        $q->whereRaw('UPPER(departamento) = ?', ['HUÁNUCO']);

                        // Si se especifica provincia, añadir el filtro de provincia (insensible a mayúsculas/minúsculas y sin espacios extra)
                        if (!empty($validated['provincia'])) {
                            $q->whereRaw('UPPER(provincia) = ?', [strtoupper(trim($validated['provincia']))]);
                        }

                        // Si se especifica distrito, añadir el filtro de distrito (insensible a mayúsculas/minúsculas y sin espacios extra)
                        if (!empty($validated['distrito'])) {
                            $q->whereRaw('UPPER(distrito) = ?', [strtoupper(trim($validated['distrito']))]);
                        }
                    });
                    break;

                case 'palabra':
                    if (!empty($validated['palabra_clave'])) {
                        $palabraClave = $validated['palabra_clave'];
                        $query->where(function($q) use ($palabraClave) {
                            $q->where('descripcion_problema', 'like', '%' . $palabraClave . '%')
                              ->orWhere('observaciones_adicionales', 'like', '%' . $palabraClave . '%')
                              ->orWhere('tipo_problema', 'like', '%' . $palabraClave . '%')
                              ->orWhereHas('presuntoResponsable', function($subQ) use ($palabraClave) {
                                  $subQ->where('nombres', 'like', '%' . $palabraClave . '%')
                                       ->orWhere('apellido_paterno', 'like', '%' . $palabraClave . '%')
                                       ->orWhere('apellido_materno', 'like', '%' . $palabraClave . '%')
                                       ->orWhere('razon_social', 'like', '%' . $palabraClave . '%');
                              });
                        });
                    } else {
                        return response()->json([
                            'success' => false,
                            'message' => 'Debe ingresar una palabra clave'
                        ], 400);
                    }
                    break;
            }

            // Añadir logging de la consulta SQL:
            Log::info('SQL Query para búsqueda de denuncias:', [
                'sql' => $query->toSql(),
                'bindings' => $query->getBindings()
            ]);

            // Obtener resultados paginados
            $denuncias = $query->paginate(5);
            
            // Procesar los resultados para la vista
            $resultados = $denuncias->map(function($denuncia) {
                // El log de ubicaciones ahora debería mostrar solo las ubicaciones que coinciden con la búsqueda
                Log::info('Ubicaciones cargadas para denuncia ' . $denuncia->codigo_denuncia . ' (filtradas):', $denuncia->ubicaciones->toArray());
                return [
                    'id' => $denuncia->id,
                    'codigo' => $denuncia->codigo_denuncia,
                    'fecha_registro' => $denuncia->created_at->format('d/m/Y'),
                    // Ahora, first() debería devolver la ubicación que realmente coincidió con la búsqueda
                    'ubicacion' => $this->formatearUbicacion($denuncia->ubicaciones->first()),
                    'descripcion' => $denuncia->descripcion_problema ?? 'Sin descripción',
                    'estado' => ucfirst($denuncia->estado),
                    'tipo' => $denuncia->tipo_denuncia === 'anonima' ? 'Anónima' : 'Sin Reserva',
                    'presunto_responsable' => $this->formatearPresuntoResponsable($denuncia->presuntoResponsable),
                    'url_detalle' => $this->generarUrlDetalle($denuncia)
                ];
            });

            Log::info('Búsqueda completada', [
                'tipo_busqueda' => $validated['tipo_busqueda'],
                'resultados_encontrados' => $denuncias->total()
            ]);

            return response()->json([
                'success' => true,
                'data' => $resultados,
                'pagination' => [
                    'current_page' => $denuncias->currentPage(),
                    'last_page' => $denuncias->lastPage(),
                    'per_page' => $denuncias->perPage(),
                    'total' => $denuncias->total(),
                    'from' => $denuncias->firstItem(),
                    'to' => $denuncias->lastItem()
                ],
                'message' => $denuncias->total() > 0 
                    ? "Se encontraron {$denuncias->total()} denuncia(s)" 
                    : 'No se encontraron denuncias que coincidan con los criterios de búsqueda'
            ]);

        } catch (\Exception $e) {
            Log::error('Error en búsqueda de denuncias: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al realizar la búsqueda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener provincias de Huánuco (lista completa)
     */
    public function obtenerProvincias(Request $request)
    {
        try {
            $departamento = $request->input('departamento');
            
            if (empty($departamento)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Departamento requerido'
                ], 400);
            }

            // Devolver todas las provincias de Huánuco
            if (strtoupper($departamento) === 'HUÁNUCO') {
                $provincias = array_keys($this->getUbicacionesHuanuco());
                
                return response()->json([
                    'success' => true,
                    'data' => $provincias
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => []
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo provincias: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener provincias'
            ], 500);
        }
    }

    /**
     * Obtener distritos de una provincia (lista completa)
     */
    public function obtenerDistritos(Request $request)
    {
        try {
            $departamento = $request->input('departamento');
            $provincia = $request->input('provincia');
            
            if (empty($departamento) || empty($provincia)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Departamento y provincia requeridos'
                ], 400);
            }

            // Devolver todos los distritos de la provincia seleccionada
            if (strtoupper($departamento) === 'HUÁNUCO') {
                $ubicaciones = $this->getUbicacionesHuanuco();
                $provinciaUpper = strtoupper($provincia);
                
                if (isset($ubicaciones[$provinciaUpper])) {
                    return response()->json([
                        'success' => true,
                        'data' => $ubicaciones[$provinciaUpper]
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => []
            ]);

        } catch (\Exception $e) {
            Log::error('Error obteniendo distritos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener distritos'
            ], 500);
        }
    }

    /**
     * Ver detalle de una denuncia específica
     */
    public function verDetalle($codigo)
    {
        try {
            $denuncia = Denuncia::with(['ubicaciones', 'presuntoResponsable', 'denunciantes'])
                               ->where('codigo_denuncia', $codigo)
                               ->first();

            if (!$denuncia) {
                return redirect()->route('consulta_denuncias')
                               ->with('error', 'Denuncia no encontrada');
            }

            return view('sirdah.detalle-denuncia', compact('denuncia'));

        } catch (\Exception $e) {
            Log::error('Error obteniendo detalle de denuncia: ' . $e->getMessage());
            return redirect()->route('consulta_denuncias')
                           ->with('error', 'Error al cargar el detalle de la denuncia');
        }
    }

    /**
     * Métodos privados de utilidad
     */
    private function formatearUbicacion($ubicacion)
    {
        if (!$ubicacion) {
            return 'Ubicación no especificada';
        }

        $partes = array_filter([
            $ubicacion->departamento,
            $ubicacion->provincia,
            $ubicacion->distrito
        ]);

        return implode(', ', $partes);
    }

    private function formatearPresuntoResponsable($presuntoResponsable)
    {
        if (!$presuntoResponsable) {
            return null;
        }

        if ($presuntoResponsable->tipo === 'natural') {
            $partes = array_filter([
                $presuntoResponsable->nombres,
                $presuntoResponsable->apellido_paterno,
                $presuntoResponsable->apellido_materno
            ]);
            return implode(' ', $partes);
        } else {
            return $presuntoResponsable->razon_social;
        }
    }

    private function generarUrlDetalle($denuncia)
    {
        return route('consulta_denuncias.detalle', $denuncia->codigo_denuncia);
    }
}