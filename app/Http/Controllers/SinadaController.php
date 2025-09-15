<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Denuncia;
use App\Models\Denunciante;
use App\Models\Ubicacion;
use App\Models\PresuntoResponsable;
use App\Models\ArchivoDenuncia;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

class SinadaController extends Controller
{
    public function index()
    {
        $this->limpiarTodasLasSesiones();
        return view('sirdah.index');
    }

    /*
|--------------------------------------------------------------------------
| Métodos para Búsqueda de Personas 
|--------------------------------------------------------------------------
*/
    public function buscarPersona(Request $request)
    {
        try {
            Log::info('Búsqueda de persona iniciada', $request->all());

            $tipoDocumento = $request->input('tipo_documento');
            $numeroDocumento = $request->input('numero_documento');

            if (empty($tipoDocumento) || empty($numeroDocumento)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tipo de documento y número son requeridos'
                ], 400);
            }

            // Validar que solo contenga números
            if (!ctype_digit($numeroDocumento)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El número de documento solo debe contener dígitos'
                ], 400);
            }

            // Validar longitud
            if ($tipoDocumento === 'dni' && strlen($numeroDocumento) !== 8) {
                return response()->json([
                    'success' => false,
                    'message' => 'El DNI debe tener exactamente 8 dígitos'
                ], 400);
            }

            if ($tipoDocumento === 'ruc' && strlen($numeroDocumento) !== 11) {
                return response()->json([
                    'success' => false,
                    'message' => 'El RUC debe tener exactamente 11 dígitos'
                ], 400);
            }

            // Buscar datos usando la API 
            $personaData = $this->obtenerDatosPersona($tipoDocumento, $numeroDocumento);

            if ($personaData && isset($personaData['success']) && $personaData['success']) {
                Log::info('Persona encontrada', [
                    'tipo_documento' => $tipoDocumento,
                    'numero_documento' => $numeroDocumento,
                    'api_source' => $personaData['api_source'] ?? 'unknown',
                    'nombre_completo' => $personaData['nombre_completo'] ?? $personaData['razon_social'] ?? 'N/A',
                    'apellidos_separados' => [
                        'nombres' => $personaData['nombres'] ?? 'N/A',
                        'apellido_paterno' => $personaData['apellido_paterno'] ?? 'N/A',
                        'apellido_materno' => $personaData['apellido_materno'] ?? 'N/A'
                    ]
                ]);

                return response()->json([
                    'success' => true,
                    'data' => $personaData,
                    'message' => 'Datos encontrados exitosamente'
                ]);
            }

            Log::warning('No se encontraron datos', [
                'tipo_documento' => $tipoDocumento,
                'numero_documento' => $numeroDocumento
            ]);

            return response()->json([
                'success' => false,
                'message' => 'No se encontraron datos para el documento proporcionado'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error en búsqueda de persona: ' . $e->getMessage(), [
                'tipo_documento' => $request->input('tipo_documento'),
                'numero_documento' => $request->input('numero_documento'),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor. Por favor, intente nuevamente.'
            ], 500);
        }
    }

    private function obtenerDatosPersona($tipoDocumento, $numeroDocumento)
    {
        try {
            if ($tipoDocumento === 'dni') {
                return $this->buscarDNI($numeroDocumento);
            } elseif ($tipoDocumento === 'ruc') {
                return $this->buscarRUC($numeroDocumento);
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error obteniendo datos de persona: ' . $e->getMessage());
            return null;
        }
    }

    private function buscarDNI($dni)
    {
        Log::info('Iniciando búsqueda DNI: ' . $dni);

        try {
            // URL 
            $url = 'http://app.regionhuanuco.gob.pe/soap_pruebas/reniecxyzabcReniec_RSHCO.php';
            $key = 'eyJVRSI6IlJlZCBkZSBzYWx1ZCBIdcOhbnVjbyIsIkNvbnN1bW8iOiJzZXJ2aWNpbyBkZSByZW5pZWMiLCJmaW5hbGlkYWQiOiJyZWdpc3RybyBkZSB2aXNpdGFzIiwiYWxnIjoiSFMyNTYifQ.e30.2hz1n7s7kJBx2zfdwVtOqRDXY_nry-sRY6Tu1dlXE7E';

            $params = [
                'cdni' => $dni,
                'key' => $key
            ];

            $fullUrl = $url . '?' . http_build_query($params);
            Log::info('URL completa: ' . $fullUrl);

            // Hacer la petición HTTP con headers optimizados
            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept' => '*/*',
                    'Accept-Language' => 'es-ES,es;q=0.9',
                    'Connection' => 'keep-alive'
                ])
                ->get($url, $params);

            Log::info('Respuesta API DNI', [
                'status_code' => $response->status(),
                'body_length' => strlen($response->body()),
                'successful' => $response->successful(),
                'raw_body' => $response->body() // Para debug
            ]);

            if ($response->successful()) {
                $rawBody = $response->body();

                // Intentar procesar la respuesta como JSON
                $isJson = $this->isValidJson($rawBody);
                Log::info('¿Es JSON válido?', ['is_json' => $isJson]);

                if ($isJson) {
                    $jsonData = json_decode($rawBody, true);
                    Log::info('Datos JSON decodificados', $jsonData);

                    // Procesar datos JSON
                    $resultado = $this->procesarRespuestaDNI($jsonData, $dni);
                    if ($resultado) {
                        return $resultado;
                    }
                } else {
                    // Si no es JSON, intentar extraer datos de texto plano
                    Log::info('Intentando procesar como texto');
                    $resultado = $this->procesarRespuestaTexto($rawBody, $dni);
                    if ($resultado) {
                        return $resultado;
                    }
                }
            } else {
                Log::error('Respuesta no exitosa', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Excepción en búsqueda DNI: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }

        Log::info('Fin búsqueda DNI - Sin resultados');
        return null;
    }

    private function isValidJson($string)
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }

    // FUNCIÓN PARA EXTRAER APELLIDOS 
    private function procesarRespuestaDNI($data, $dni)
    {
        Log::info('Procesando respuesta DNI - DATOS COMPLETOS', [
            'data_type' => gettype($data),
            'data_keys' => is_array($data) ? array_keys($data) : 'no es array',
            'data_content' => $data,
            'dni' => $dni
        ]);

        if (!$data || !is_array($data)) {
            Log::warning('Datos no válidos para procesar');
            return null;
        }

        // Inicializar resultado
        $resultado = [
            'success' => true,
            'tipo' => 'natural',
            'api_source' => 'API Huánuco RENIEC',
            'dni' => $dni
        ];

        //Listas más completas de posibles campos en la respuesta de la API
        $posiblesNombres = [
            'nombres',
            'prenombres',
            'primer_nombre',
            'name',
            'firstName',
            'first_name',
            'nombre',
            'prenombre',
            'nombres_completos'
        ];

        $posiblesApellidoP = [
            'apellidoPaterno',
            'apellido_paterno',
            'paterno',
            'paternalSurname',
            'apellido_p',
            'ap_paterno',
            'primer_apellido',
            'apellidop',
            'apellido1'
        ];

        $posiblesApellidoM = [
            'apellidoMaterno',
            'apellido_materno',
            'materno',
            'maternalSurname',
            'apellido_m',
            'ap_materno',
            'segundo_apellido',
            'apellidom',
            'apellido2'
        ];

        //Buscar en todos los campos de la respuesta
        Log::info('Buscando nombres en campos:', $posiblesNombres);
        foreach ($posiblesNombres as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['nombres'] = strtoupper(trim($data[$campo]));
                Log::info("✓ Nombres encontrado en campo: $campo", ['valor' => $resultado['nombres']]);
                break;
            }
        }

        Log::info('Buscando apellido paterno en campos:', $posiblesApellidoP);
        foreach ($posiblesApellidoP as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['apellido_paterno'] = strtoupper(trim($data[$campo]));
                Log::info("✓ Apellido paterno encontrado en campo: $campo", ['valor' => $resultado['apellido_paterno']]);
                break;
            }
        }

        Log::info('Buscando apellido materno en campos:', $posiblesApellidoM);
        foreach ($posiblesApellidoM as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['apellido_materno'] = strtoupper(trim($data[$campo]));
                Log::info("✓ Apellido materno encontrado en campo: $campo", ['valor' => $resultado['apellido_materno']]);
                break;
            }
        }

        //Si no encontramos apellidos separados, intentar extraer de nombre completo
        if (empty($resultado['apellido_paterno']) && empty($resultado['apellido_materno'])) {
            Log::info('No se encontraron apellidos separados, buscando en nombre_completo');

            $camposNombreCompleto = ['nombre_completo', 'nombreCompleto', 'full_name', 'fullName', 'nombre_apellidos'];

            foreach ($camposNombreCompleto as $campo) {
                if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                    $nombreCompleto = strtoupper(trim($data[$campo]));
                    Log::info("Nombre completo encontrado en campo: $campo", ['valor' => $nombreCompleto]);

                    // Intentar separar apellidos del nombre completo
                    $partesNombre = preg_split('/\s+/', $nombreCompleto);
                    Log::info('Partes del nombre completo:', $partesNombre);

                    if (count($partesNombre) >= 3) {
                        // Formato común: APELLIDO_PATERNO APELLIDO_MATERNO NOMBRES...
                        if (empty($resultado['apellido_paterno'])) {
                            $resultado['apellido_paterno'] = $partesNombre[0];
                            Log::info('✓ Apellido paterno extraído de nombre completo:', ['valor' => $resultado['apellido_paterno']]);
                        }
                        if (empty($resultado['apellido_materno'])) {
                            $resultado['apellido_materno'] = $partesNombre[1];
                            Log::info('✓ Apellido materno extraído de nombre completo:', ['valor' => $resultado['apellido_materno']]);
                        }
                        if (empty($resultado['nombres'])) {
                            $resultado['nombres'] = implode(' ', array_slice($partesNombre, 2));
                            Log::info('✓ Nombres extraídos de nombre completo:', ['valor' => $resultado['nombres']]);
                        }
                    }
                    break;
                }
            }
        }

        // Buscar en campos con patrones similares
        if (empty($resultado['nombres']) || empty($resultado['apellido_paterno']) || empty($resultado['apellido_materno'])) {
            Log::info('Buscando en todos los campos de la respuesta...');

            foreach ($data as $key => $value) {
                if (is_string($value) && !empty(trim($value))) {
                    $keyLower = strtolower($key);
                    $valueTrimmed = strtoupper(trim($value));

                    // Buscar nombres
                    if (
                        empty($resultado['nombres']) &&
                        (strpos($keyLower, 'nombre') !== false || strpos($keyLower, 'name') !== false) &&
                        strpos($keyLower, 'apellido') === false && strpos($keyLower, 'surname') === false
                    ) {
                        $resultado['nombres'] = $valueTrimmed;
                        Log::info("✓ Nombres encontrado en campo genérico: $key", ['valor' => $valueTrimmed]);
                    }

                    // Buscar apellido paterno
                    if (
                        empty($resultado['apellido_paterno']) &&
                        (strpos($keyLower, 'paterno') !== false || strpos($keyLower, 'apellido1') !== false ||
                            strpos($keyLower, 'primer') !== false)
                    ) {
                        $resultado['apellido_paterno'] = $valueTrimmed;
                        Log::info("✓ Apellido paterno encontrado en campo genérico: $key", ['valor' => $valueTrimmed]);
                    }

                    // Buscar apellido materno
                    if (
                        empty($resultado['apellido_materno']) &&
                        (strpos($keyLower, 'materno') !== false || strpos($keyLower, 'apellido2') !== false ||
                            strpos($keyLower, 'segundo') !== false)
                    ) {
                        $resultado['apellido_materno'] = $valueTrimmed;
                        Log::info("✓ Apellido materno encontrado en campo genérico: $key", ['valor' => $valueTrimmed]);
                    }
                }
            }
        }

        // Construir nombre completo con apellidos separados
        $nombreCompleto = '';
        if (!empty($resultado['nombres']) || !empty($resultado['apellido_paterno']) || !empty($resultado['apellido_materno'])) {
            $partes = array_filter([
                $resultado['nombres'] ?? '',
                $resultado['apellido_paterno'] ?? '',
                $resultado['apellido_materno'] ?? ''
            ]);
            $nombreCompleto = implode(' ', $partes);
        }

        // Si aún no tenemos nombre completo, usar el campo directo
        if (empty($nombreCompleto)) {
            $camposNombreCompleto = ['nombre_completo', 'nombreCompleto', 'full_name', 'fullName'];
            foreach ($camposNombreCompleto as $campo) {
                if (isset($data[$campo]) && !empty($data[$campo])) {
                    $nombreCompleto = strtoupper(trim($data[$campo]));
                    break;
                }
            }
        }

        if (!empty($nombreCompleto)) {
            $resultado['nombre_completo'] = $nombreCompleto;

            // Procesar ubigeo directamente de la API
            $this->procesarUbigeoDeAPI($data, $resultado);

            // Buscar dirección en los datos
            $this->buscarDireccionEnDatos($data, $resultado);

            // Log final con todos los datos extraídos
            Log::info('✓ RESULTADO FINAL DNI PROCESADO', [
                'dni' => $resultado['dni'],
                'nombres' => $resultado['nombres'] ?? 'NO ENCONTRADO',
                'apellido_paterno' => $resultado['apellido_paterno'] ?? 'NO ENCONTRADO',
                'apellido_materno' => $resultado['apellido_materno'] ?? 'NO ENCONTRADO',
                'nombre_completo' => $resultado['nombre_completo'],
                'ubicacion' => [
                    'departamento' => $resultado['departamento'] ?? 'N/A',
                    'provincia' => $resultado['provincia'] ?? 'N/A',
                    'distrito' => $resultado['distrito'] ?? 'N/A',
                    'ubigeo' => $resultado['ubigeo'] ?? 'N/A'
                ]
            ]);
            return $resultado;
        }
        Log::warning('No se pudo construir nombre completo válido');
        return null;
    }
    // FUNCIÓN PARA BUSCAR RUC
    private function buscarRUC($ruc)
    {
        Log::info('Iniciando búsqueda RUC: ' . $ruc);

        try {
            $url = 'http://app.regionhuanuco.gob.pe/soap_pruebas/sunat.php';

            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept' => '*/*',
                    'Accept-Language' => 'es-ES,es;q=0.9',
                    'Connection' => 'keep-alive'
                ])
                ->get($url, ['ruc' => $ruc]);

            Log::info('Respuesta API RUC', [
                'status_code' => $response->status(),
                'body_length' => strlen($response->body()),
                'successful' => $response->successful(),
                'raw_body' => $response->body() // Para debug
            ]);

            if ($response->successful()) {
                $rawBody = $response->body();

                // Intentar procesar como JSON
                $isJson = $this->isValidJson($rawBody);
                Log::info('RUC - ¿Es JSON válido?', ['is_json' => $isJson]);

                if ($isJson) {
                    $jsonData = json_decode($rawBody, true);
                    Log::info('RUC - Datos JSON decodificados', $jsonData);

                    // Procesar datos JSON del RUC
                    $resultado = $this->procesarRespuestaRUC($jsonData, $ruc);
                    if ($resultado) {
                        return $resultado;
                    }
                } else {
                    Log::info('RUC - Respuesta no es JSON válido, intentando procesar como texto');
                    // Intentar procesar como texto si no es JSON
                    $resultado = $this->procesarRespuestaRUCTexto($rawBody, $ruc);
                    if ($resultado) {
                        return $resultado;
                    }
                }
            } else {
                Log::error('RUC - Respuesta no exitosa', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Excepción en búsqueda RUC: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }

        Log::info('Fin búsqueda RUC - Sin resultados');
        return null;
    }

    // FUNCIÓN para procesar respuesta RUC 
    private function procesarRespuestaRUC($data, $ruc)
    {
        Log::info('Procesando respuesta RUC - DATOS COMPLETOS', [
            'data_type' => gettype($data),
            'data_keys' => is_array($data) ? array_keys($data) : 'no es array',
            'data_content' => $data,
            'ruc' => $ruc
        ]);

        if (!$data || !is_array($data)) {
            Log::warning('RUC - Datos no válidos para procesar');
            return null;
        }

        // Inicializar resultado
        $resultado = [
            'success' => true,
            'tipo' => 'juridica',
            'api_source' => 'API Huánuco SUNAT',
            'ruc' => $ruc
        ];

        // MAPEO basado en la estructura real de la API 
        $camposRazonSocial = [
            'ddp_nombre',          
            'razonSocial',
            'razon_social',
            'nombre_comercial',
            'business_name',
            'nombre'
        ];

        $camposEstado = [
            'ddp_estado',             
            'desc_estado',
            'estado',
            'status',
            'situacion',
            'condition'
        ];

        $camposDireccion = [
            'ddp_nomvia',          
            'ddp_numer',            
            'direccion',
            'domicilio',
            'address',
            'direccion_completa'
        ];

        // Campos para representante legal
        $camposRepresentante = [
            'ddp_repleg',           
            'representante_legal',
            'rep_legal',
            'representative'
        ];

        $camposCargo = [
            'ddp_cargorl',          
            'cargo_representante',
            'cargo',
            'position'
        ];

        // Buscar razón social
        foreach ($camposRazonSocial as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['razon_social'] = strtoupper(trim($data[$campo]));
                Log::info("✅ RUC - Razón social encontrada en campo: $campo", ['valor' => $resultado['razon_social']]);
                break;
            }
        }

        // Buscar estado
        foreach ($camposEstado as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['estado'] = strtoupper(trim($data[$campo]));
                Log::info("✅ RUC - Estado encontrado en campo: $campo", ['valor' => $resultado['estado']]);
                break;
            }
        }

        // Buscar representante legal
        foreach ($camposRepresentante as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['representante_legal'] = strtoupper(trim($data[$campo]));
                Log::info("✅ RUC - Representante legal encontrado en campo: $campo", ['valor' => $resultado['representante_legal']]);
                break;
            }
        }

        // Buscar cargo del representante
        foreach ($camposCargo as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['cargo_representante'] = strtoupper(trim($data[$campo]));
                Log::info("✅ RUC - Cargo representante encontrado en campo: $campo", ['valor' => $resultado['cargo_representante']]);
                break;
            }
        }

        // CONSTRUIR DIRECCIÓN COMPLETA BASADA EN LOS CAMPOS DE LA API
        $direccionPartes = [];

        // Agregar nombre de vía si existe
        if (isset($data['ddp_nomvia']) && !empty(trim($data['ddp_nomvia']))) {
            $direccionPartes[] = trim($data['ddp_nomvia']);
        }

        // Agregar número si existe
        if (isset($data['ddp_numer']) && !empty(trim($data['ddp_numer']))) {
            $direccionPartes[] = 'NRO. ' . trim($data['ddp_numer']);
        }

        // Agregar zona/distrito si existe
        if (isset($data['ddp_nonzon']) && !empty(trim($data['ddp_nonzon']))) {
            $direccionPartes[] = trim($data['ddp_nonzon']);
        }

        // Agregar referencia si existe
        if (isset($data['ddp_refer']) && !empty(trim($data['ddp_refer']))) {
            $direccionPartes[] = '(' . trim($data['ddp_refer']) . ')';
        }

        // Si no se construyó dirección con campos específicos, buscar en campos generales
        if (empty($direccionPartes)) {
            foreach ($camposDireccion as $campo) {
                if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                    $direccionPartes[] = trim($data[$campo]);
                    Log::info("✅ RUC - Dirección encontrada en campo: $campo", ['valor' => $data[$campo]]);
                    break;
                }
            }
        }

        $resultado['direccion'] = !empty($direccionPartes) ? implode(' ', $direccionPartes) : 'N/A';

        // PROCESAR UBICACIÓN GEOGRÁFICA
        $ubicacionPartes = [];

        // Buscar departamento
        if (isset($data['desc_dep']) && !empty(trim($data['desc_dep']))) {
            $resultado['departamento'] = strtoupper(trim($data['desc_dep']));
            $ubicacionPartes[] = $resultado['departamento'];
        }

        // Buscar provincia  
        if (isset($data['desc_prov']) && !empty(trim($data['desc_prov']))) {
            $resultado['provincia'] = strtoupper(trim($data['desc_prov']));
            $ubicacionPartes[] = $resultado['provincia'];
        }

        // Buscar distrito
        if (isset($data['desc_dist']) && !empty(trim($data['desc_dist']))) {
            $resultado['distrito'] = strtoupper(trim($data['desc_dist']));
            $ubicacionPartes[] = $resultado['distrito'];
        }

        // Si no se encontró ubicación específica, usar valores por defecto
        if (empty($resultado['departamento'])) {
            $resultado['departamento'] = 'HUÁNUCO';
        }
        if (empty($resultado['provincia'])) {
            $resultado['provincia'] = 'HUÁNUCO';
        }
        if (empty($resultado['distrito'])) {
            $resultado['distrito'] = 'HUÁNUCO';
        }

        // BUSCAR ACTIVIDAD ECONÓMICA
        if (isset($data['desc_ciiu']) && !empty(trim($data['desc_ciiu']))) {
            $resultado['actividad_economica'] = trim($data['desc_ciiu']);
        }

        // BUSCAR CÓDIGO UBIGEO
        if (isset($data['ddp_ubigeo']) && !empty(trim($data['ddp_ubigeo']))) {
            $resultado['ubigeo'] = trim($data['ddp_ubigeo']);
        }

        // Verificar que tengamos al menos la razón social para considerar exitoso
        if (!empty($resultado['razon_social'])) {
            Log::info('✅ RESULTADO FINAL RUC PROCESADO', [
                'ruc' => $resultado['ruc'],
                'razon_social' => $resultado['razon_social'],
                'representante_legal' => $resultado['representante_legal'] ?? 'N/A',
                'cargo_representante' => $resultado['cargo_representante'] ?? 'N/A',
                'estado' => $resultado['estado'] ?? 'N/A',
                'direccion' => $resultado['direccion'],
                'ubicacion' => [
                    'departamento' => $resultado['departamento'],
                    'provincia' => $resultado['provincia'],
                    'distrito' => $resultado['distrito']
                ],
                'actividad_economica' => $resultado['actividad_economica'] ?? 'N/A'
            ]);

            return $resultado;
        }

        Log::warning('RUC - No se pudo extraer razón social válida');
        return null;
    }


    // FUNCIÓN PARA PROCESAR RUC COMO TEXTO PLANO
    private function procesarRespuestaRUCTexto($texto, $ruc)
    {
        Log::info('RUC - Procesando como texto plano', ['texto_length' => strlen($texto)]);

        // Buscar patrones en el texto con expresiones regulares
        $patterns = [
            'razon_social' => '/(?:razon\s*social|nombre|ddp_nombre)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s\.\-]+)/i',
            'estado' => '/(?:estado|ddp_estado|situacion)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s]+)/i',
            'direccion' => '/(?:direccion|domicilio|ddp_nomvia)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s\.\-\,\d]+)/i'
        ];

        $resultado = [
            'success' => true,
            'tipo' => 'juridica',
            'api_source' => 'API Huánuco SUNAT (texto)',
            'ruc' => $ruc
        ];

        foreach ($patterns as $campo => $pattern) {
            if (preg_match($pattern, $texto, $matches)) {
                $valor = strtoupper(trim($matches[1]));
                $resultado[$campo] = $valor;
                Log::info("✓ RUC - $campo encontrado en texto: $pattern", ['match' => $valor]);
            }
        }

        // Si encontramos al menos razón social
        if (!empty($resultado['razon_social'])) {
            // Asignar valores por defecto para ubicación
            $resultado['departamento'] = 'HUÁNUCO';
            $resultado['provincia'] = 'HUÁNUCO';
            $resultado['distrito'] = 'HUÁNUCO';

            Log::info('✓ RUC - Resultado desde texto procesado', $resultado);
            return $resultado;
        }

        return null;
    }

    /**
     * Procesar ubigeo directamente de la respuesta de la API
     */
    private function procesarUbigeoDeAPI($data, &$resultado)
    {
        Log::info('Procesando ubigeo de la API', ['data_keys' => array_keys($data)]);

        // Buscar campo ubigeo en diferentes formatos posibles
        $posiblesUbigeo = ['ubigeo', 'codigo_ubigeo', 'ubigeo_code', 'location_code', 'ubigeo_inei', 'codigoUbigeo'];

        foreach ($posiblesUbigeo as $campo) {
            if (isset($data[$campo]) && !empty($data[$campo])) {
                $ubigeoValue = trim($data[$campo]);
                Log::info("Ubigeo encontrado en campo: $campo", ['valor' => $ubigeoValue]);

                // Verificar si el ubigeo viene en formato "DEPARTAMENTO/PROVINCIA/DISTRITO"
                if (strpos($ubigeoValue, '/') !== false) {
                    $partes = explode('/', $ubigeoValue);
                    if (count($partes) >= 3) {
                        $resultado['departamento'] = strtoupper(trim($partes[0]));
                        $resultado['provincia'] = strtoupper(trim($partes[1]));
                        $resultado['distrito'] = strtoupper(trim($partes[2]));
                        $resultado['ubigeo'] = $ubigeoValue;

                        Log::info('✓ Ubigeo procesado desde API', [
                            'departamento' => $resultado['departamento'],
                            'provincia' => $resultado['provincia'],
                            'distrito' => $resultado['distrito'],
                            'ubigeo_original' => $ubigeoValue
                        ]);
                        return;
                    }
                }
                // Si es un código numérico, guardarlo tal como viene
                elseif (is_numeric($ubigeoValue)) {
                    $resultado['ubigeo'] = $ubigeoValue;
                    // Intentar decodificar si es un código INEI estándar
                    $ubicacionDecodificada = $this->decodificarUbigeoINEI($ubigeoValue);
                    if ($ubicacionDecodificada) {
                        $resultado['departamento'] = $ubicacionDecodificada['departamento'];
                        $resultado['provincia'] = $ubicacionDecodificada['provincia'];
                        $resultado['distrito'] = $ubicacionDecodificada['distrito'];
                        Log::info('✓ Ubigeo INEI decodificado', $ubicacionDecodificada);
                        return;
                    }
                }
                // Si viene como texto simple, guardarlo
                else {
                    $resultado['ubigeo'] = $ubigeoValue;
                }
            }
        }

        // Buscar campos de ubicación por separado en la respuesta de la API
        $camposUbicacion = [
            'departamento' => ['state', 'region', 'dep', 'department', 'dpto', 'estado'],
            'provincia' => ['county', 'state_district', 'provincia', 'prov', 'province', 'ciudad'],
            'distrito' => ['city_district', 'suburb', 'town', 'village', 'municipality', 'city'] // 'city' como último recurso
        ];

        foreach ($camposUbicacion as $tipo => $campos) {
            if (empty($resultado[$tipo])) { // Solo si no se encontró en ubigeo
                foreach ($campos as $campo) {
                    if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                        $resultado[$tipo] = strtoupper(trim($data[$campo]));
                        Log::info("✓ $tipo encontrado en campo: $campo", ['valor' => $resultado[$tipo]]);
                        break;
                    }
                }
            }
        }

        // Si no se encontró ubicación específica, usar valores por defecto de Huánuco
        if (empty($resultado['departamento'])) {
            $resultado['departamento'] = 'HUÁNUCO';
            Log::info('Departamento asignado por defecto: HUÁNUCO');
        }
        if (empty($resultado['provincia'])) {
            $resultado['provincia'] = 'HUÁNUCO';
            Log::info('Provincia asignada por defecto: HUÁNUCO');
        }
        if (empty($resultado['distrito'])) {
            $resultado['distrito'] = 'HUÁNUCO';
            Log::info('Distrito asignado por defecto: HUÁNUCO');
        }
    }

    /**
     * Decodificar ubigeo INEI estándar (6 dígitos)
     */
    private function decodificarUbigeoINEI($ubigeo)
    {
        if (strlen($ubigeo) !== 6) {
            return null;
        }

        $dpto = substr($ubigeo, 0, 2);
        $prov = substr($ubigeo, 2, 2);
        $dist = substr($ubigeo, 4, 2);

        // Solo procesar si es código de Huánuco (10)
        if ($dpto !== '10') {
            return null;
        }

        // Mapear provincias de Huánuco
        $provincias = [
            '01' => 'HUÁNUCO',
            '02' => 'AMBO',
            '03' => 'DOS DE MAYO',
            '04' => 'HUACAYBAMBA',
            '05' => 'HUAMALÍES',
            '06' => 'LEONCIO PRADO',
            '07' => 'MARAÑÓN',
            '08' => 'PACHITEA',
            '09' => 'PUERTO INCA',
            '10' => 'LAURICOCHA',
            '11' => 'YAROWILCA'
        ];

        $nombreProvincia = $provincias[$prov] ?? 'HUÁNUCO';

        return [
            'departamento' => 'HUÁNUCO',
            'provincia' => $nombreProvincia,
            'distrito' => 'DISTRITO ' . $dist // Genérico si no tenemos el nombre exacto
        ];
    }

    // FUNCIÓN PARA PROCESAR TEXTO PLANO
    private function procesarRespuestaTexto($texto, $dni)
    {
        Log::info('Procesando como texto plano', ['texto_length' => strlen($texto)]);

        // Buscar patrones de nombres en el texto con expresiones regulares 
        $patterns = [
            'nombres' => '/(?:nombres?|name)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s]+)/i',
            'apellido_paterno' => '/(?:apellido\s*paterno|paterno|primer\s*apellido)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s]+)/i',
            'apellido_materno' => '/(?:apellido\s*materno|materno|segundo\s*apellido)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s]+)/i',
            'nombre_completo' => '/(?:nombre\s*completo|full\s*name)\s*[:=]\s*([A-ZÁÉÍÓÚÑ\s]+)/i'
        ];

        $resultado = [
            'success' => true,
            'tipo' => 'natural',
            'api_source' => 'API Huánuco RENIEC (texto)',
            'dni' => $dni
        ];

        foreach ($patterns as $campo => $pattern) {
            if (preg_match($pattern, $texto, $matches)) {
                $valor = strtoupper(trim($matches[1]));
                $resultado[$campo] = $valor;
                Log::info("✓ $campo encontrado en texto: $pattern", ['match' => $valor]);
            }
        }

        // Si no encontramos apellidos separados pero sí nombre completo, intentar separar
        if (
            empty($resultado['apellido_paterno']) && empty($resultado['apellido_materno']) &&
            !empty($resultado['nombre_completo'])
        ) {

            $partesNombre = preg_split('/\s+/', $resultado['nombre_completo']);
            if (count($partesNombre) >= 3) {
                $resultado['apellido_paterno'] = $partesNombre[0];
                $resultado['apellido_materno'] = $partesNombre[1];
                $resultado['nombres'] = implode(' ', array_slice($partesNombre, 2));

                Log::info('✓ Apellidos separados del nombre completo', [
                    'apellido_paterno' => $resultado['apellido_paterno'],
                    'apellido_materno' => $resultado['apellido_materno'],
                    'nombres' => $resultado['nombres']
                ]);
            }
        }

        // Buscar ubigeo en el texto
        if (preg_match('/ubigeo\s*[:=]\s*([A-ZÁÉÍÓÚÑ\/\s]+)/i', $texto, $matches)) {
            $ubigeoTexto = trim($matches[1]);
            if (strpos($ubigeoTexto, '/') !== false) {
                $partes = explode('/', $ubigeoTexto);
                if (count($partes) >= 3) {
                    $resultado['departamento'] = strtoupper(trim($partes[0]));
                    $resultado['provincia'] = strtoupper(trim($partes[1]));
                    $resultado['distrito'] = strtoupper(trim($partes[2]));
                    $resultado['ubigeo'] = $ubigeoTexto;
                }
            }
        }

        // Si encontramos al menos un nombre
        if (!empty($resultado['nombres']) || !empty($resultado['nombre_completo'])) {
            // Construir nombre completo si no existe
            if (empty($resultado['nombre_completo'])) {
                $partes = array_filter([
                    $resultado['nombres'] ?? '',
                    $resultado['apellido_paterno'] ?? '',
                    $resultado['apellido_materno'] ?? ''
                ]);
                $resultado['nombre_completo'] = implode(' ', $partes);
            }

            // Asignar valores por defecto para ubicación si no se encontraron
            if (empty($resultado['departamento'])) {
                $resultado['departamento'] = 'HUÁNUCO';
            }
            if (empty($resultado['provincia'])) {
                $resultado['provincia'] = 'HUÁNUCO';
            }
            if (empty($resultado['distrito'])) {
                $resultado['distrito'] = 'HUÁNUCO';
            }

            // Buscar dirección en el texto
            if (preg_match('/direccion\s*[:=]\s*([^\n]+)/i', $texto, $matches)) {
                $resultado['direccion'] = trim($matches[1]);
            }

            Log::info('✓ Resultado desde texto procesado', $resultado);
            return $resultado;
        }

        return null;
    }

    private function buscarDireccionEnDatos($data, &$resultado)
    {
        $camposDireccion = ['direccion', 'domicilio', 'address', 'dir', 'direccionCompleta', 'direccion_completa'];

        foreach ($camposDireccion as $campo) {
            if (isset($data[$campo]) && !empty(trim($data[$campo]))) {
                $resultado['direccion'] = trim($data[$campo]);
                Log::info("✓ Dirección encontrada en campo: $campo", ['valor' => $resultado['direccion']]);
                return;
            }
        }

        // Si no encontramos dirección específica, buscar en todos los campos
        foreach ($data as $key => $value) {
            if (
                is_string($value) && !empty(trim($value)) &&
                (strpos(strtolower($key), 'dir') !== false ||
                    strpos(strtolower($key), 'dom') !== false ||
                    strpos(strtolower($key), 'add') !== false)
            ) {
                $resultado['direccion'] = trim($value);
                Log::info("✓ Dirección encontrada en campo general: $key", ['valor' => $resultado['direccion']]);
                return;
            }
        }
    }

    /*
|--------------------------------------------------------------------------
| Métodos para Guardar y Obtener Datos de Sesión 
|--------------------------------------------------------------------------
*/

    /**
     * Modificar el método guardarDatoDenuncia para incluir archivos de sesión
     */
    public function guardarDatoDenuncia(Request $request)
    {
        try {
            Log::info('Guardando datos de denuncia', [
                'url' => $request->url(),
                'data' => $request->all()
            ]);

            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $seccion = $this->determinarSeccion($request);

            // Obtener todos los datos excepto el token
            $datos = $request->except(['_token']);

            // Si es la sección de medios probatorios, incluir archivos de sesión
            if ($seccion === 'medios_probatorios') {
                $sessionKeyArchivos = 'archivos_medios_probatorios_' . $tipoDenuncia;
                $archivosEnSesion = Session::get($sessionKeyArchivos, []);

                // Agregar información de archivos a los datos
                $datos['archivos_en_sesion'] = array_map(function ($archivo) {
                    return [
                        'id' => $archivo['id'],
                        'tipo' => $archivo['tipo'],
                        'nombre' => $archivo['nombre'],
                        'archivo_original' => $archivo['archivo_original'],
                        'size_formatted' => $archivo['size_formatted']
                    ];
                }, $archivosEnSesion);

                $datos['total_archivos'] = count($archivosEnSesion);
            }

            // Si no hay sección específica en los datos, usar la determinada
            if (!isset($datos['seccion'])) {
                $datos['seccion'] = $seccion;
            }

            // Agregar timestamp
            $datos['timestamp'] = now()->format('Y-m-d H:i:s');
            $datos['tipo_denuncia'] = $tipoDenuncia;

            //Limpiar sesiones de 'describa_denunciado' y 'presunto_responsable'
            if ($seccion === 'denunciado') {
                $identificoCausante = $datos['identifico_causante'] ?? null;
                $conoceDniRuc = $datos['conoce_dni_ruc'] ?? null;

                $presuntoResponsableKey = 'denuncia_' . $tipoDenuncia . '.presunto_responsable';
                $describaDenunciadoKey = 'denuncia_' . $tipoDenuncia . '.describa_denunciado';

                // Condición 1: Si "NO" a "¿Se identificó quien causa el problema?"
                if ($identificoCausante === 'no') {
                    Session::forget($presuntoResponsableKey);
                    Session::forget($describaDenunciadoKey);
                    Log::info('🧹 Sesiones de presunto_responsable y describa_denunciado limpiadas porque identifico_causante = NO');
                }
                // Condición 2: Si "SI" a "¿Se identificó quien causa el problema?" Y "SI" a "¿Conoce el DNI o RUC?"
                elseif ($identificoCausante === 'si' && $conoceDniRuc === 'si') {
                    Session::forget($describaDenunciadoKey); // Limpiar descripción manual si se conoce DNI/RUC
                    Log::info('🧹 Sesión de describa_denunciado limpiada porque conoce_dni_ruc = SI');
                }
                // Condición 3: Si "SI" a "¿Se identificó quien causa el problema?" Y "NO" a "¿Conoce el DNI o RUC?"
                elseif ($identificoCausante === 'si' && $conoceDniRuc === 'no') {
                    Session::forget($presuntoResponsableKey); // Limpiar resultados de búsqueda API si NO se conoce DNI/RUC
                    Log::info('🧹 Sesión de presunto_responsable limpiada porque conoce_dni_ruc = NO');
                }
            }

            // Guardar en sesión
            $sessionKey = 'denuncia_' . $tipoDenuncia . '.' . $seccion;
            Session::put($sessionKey, $datos);

            Log::info('Datos guardados en sesión exitosamente', [
                'session_key' => $sessionKey,
                'seccion' => $seccion,
                'tipo_denuncia' => $tipoDenuncia,
                'datos_count' => count($datos),
                'archivos_incluidos' => $seccion === 'medios_probatorios' ? $datos['total_archivos'] : 0
            ]);

            // Determinar el siguiente paso basado en la sección actual y los datos
            $nextStep = $this->determinarSiguientePaso($tipoDenuncia, $seccion, $datos);

            return response()->json([
                'success' => true,
                'message' => 'Datos guardados correctamente en sesión',
                'seccion' => $seccion,
                'session_key' => $sessionKey,
                'tipo_denuncia' => $tipoDenuncia,
                'next_step' => $nextStep,
                'archivos_guardados' => $seccion === 'medios_probatorios' ? $datos['total_archivos'] : 0
            ]);
        } catch (\Exception $e) {
            Log::error('Error guardando datos de denuncia', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function obtenerDatos(Request $request)
    {
        try {
            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $seccion = $request->input('seccion');

            Log::info('Obteniendo datos:', [
                'tipo_denuncia' => $tipoDenuncia,
                'seccion' => $seccion
            ]);

            if ($seccion) {
                // Obtener datos de una sección específica
                $sessionKey = 'denuncia_' . $tipoDenuncia . '.' . $seccion;
                $datos = Session::get($sessionKey, []);

                return response()->json([
                    'success' => true,
                    'seccion' => $seccion,
                    'datos' => $datos,
                    'session_key' => $sessionKey
                ]);
            } else {
                // Obtener todos los datos de la denuncia
                $denunciaData = [];
                $ubicaciones = Session::get('ubicaciones_' . $tipoDenuncia, []);
                $denunciantes = Session::get('denunciantes_sin_reserva', []);

                // Obtener todas las secciones guardadas
                $secciones = ['problema_ambiental', 'denunciado', 'describa_denunciado', 'presunto_responsable', 'medios_probatorios'];

                foreach ($secciones as $seccionItem) {
                    $sessionKey = 'denuncia_' . $tipoDenuncia . '.' . $seccionItem;
                    $datos = Session::get($sessionKey, []);
                    if (!empty($datos)) {
                        $denunciaData[$seccionItem] = $datos;
                    }
                }

                return response()->json([
                    'success' => true,
                    'denuncia_data' => $denunciaData,
                    'ubicaciones' => $ubicaciones,
                    'denunciantes' => $denunciantes,
                    'tipo_denuncia' => $tipoDenuncia
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error obteniendo datos:', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos: ' . $e->getMessage()
            ], 500);
        }
    }

    /*
|--------------------------------------------------------------------------
| Métodos para Denuncia Sin Reserva-PARA DENUNCIANTE
|--------------------------------------------------------------------------
*/

    public function denunciaSinReservaDenunciante()
    {
        $denunciantes = Session::get('denunciantes_sin_reserva', []);
        return view('sirdah.denuncia-sin-reserva.denunciante', compact('denunciantes'));
    }

    public function guardarDenunciante(Request $request)
    {
        try {
            Log::info('Guardando denunciante', $request->all());

            $denuncianteData = $request->input('denunciante');
            $editingIndex = $request->input('editing_index', -1);

            if (!$denuncianteData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos del denunciante requeridos'
                ], 400);
            }

            // Validaciones existentes...
            if (empty($denuncianteData['email'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'El email es obligatorio'
                ], 400);
            }

            if (isset($denuncianteData['tipo']) && $denuncianteData['tipo'] === 'natural') {
                if (empty($denuncianteData['edad']) || empty($denuncianteData['genero'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Edad y género son obligatorios para persona natural'
                    ], 400);
                }
            }

            // Obtener denunciantes existentes
            $denunciantes = Session::get('denunciantes_sin_reserva', []);

            // Agregar ID único si no existe
            if (!isset($denuncianteData['id'])) {
                $denuncianteData['id'] = uniqid('den_');
            }

            // Agregar timestamp
            $denuncianteData['timestamp'] = now()->format('Y-m-d H:i:s');

            // Selección automática de representante
            if ($editingIndex >= 0 && isset($denunciantes[$editingIndex])) {
                // Actualizar existente - mantener estado de representante
                $denunciantes[$editingIndex] = array_merge($denunciantes[$editingIndex], $denuncianteData);
                $message = 'Denunciante actualizado correctamente';
            } else {
                // Agregar nuevo denunciante
                // Si es el primer denunciante, marcarlo automáticamente como representante
                if (empty($denunciantes)) {
                    $denuncianteData['es_representante'] = true;
                    Log::info('Primer denunciante marcado automáticamente como representante');
                } else {
                    $denuncianteData['es_representante'] = false;
                }

                $denunciantes[] = $denuncianteData;
                $message = 'Denunciante agregado correctamente';
            }

            // Guardar en sesión
            Session::put('denunciantes_sin_reserva', $denunciantes);

            Log::info('Denunciante guardado. Total: ' . count($denunciantes));

            return response()->json([
                'success' => true,
                'message' => $message,
                'denunciantes' => $denunciantes,
                'auto_representante' => empty($denunciantes) ? false : $denunciantes[0]['es_representante'] ?? false
            ]);
        } catch (\Exception $e) {
            Log::error('Error guardando denunciante: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function obtenerDenunciantes()
    {
        try {
            $denunciantes = Session::get('denunciantes_sin_reserva', []);

            return response()->json([
                'success' => true,
                'denunciantes' => $denunciantes
            ]);
        } catch (\Exception $e) {
            Log::error('Error obteniendo denunciantes: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener denunciantes',
                'denunciantes' => []
            ], 500);
        }
    }

    public function eliminarDenunciante(Request $request)
    {
        try {
            $index = $request->input('index');

            if ($index === null || $index < 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Índice inválido'
                ], 400);
            }

            $denunciantes = Session::get('denunciantes_sin_reserva', []);

            if (isset($denunciantes[$index])) {
                array_splice($denunciantes, $index, 1);
                $denunciantes = array_values($denunciantes);

                Session::put('denunciantes_sin_reserva', $denunciantes);

                return response()->json([
                    'success' => true,
                    'message' => 'Denunciante eliminado correctamente',
                    'denunciantes' => $denunciantes
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Denunciante no encontrado'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error eliminando denunciante: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar denunciante'
            ], 500);
        }
    }

    public function toggleRepresentante(Request $request)
    {
        try {
            $index = $request->input('index');
            $esRepresentante = $request->input('es_representante');

            if ($index === null || $index < 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Índice inválido'
                ], 400);
            }

            $denunciantes = Session::get('denunciantes_sin_reserva', []);

            if (isset($denunciantes[$index])) {
                // Si se marca como representante, desmarcar otros
                if ($esRepresentante) {
                    foreach ($denunciantes as $i => $denunciante) {
                        $denunciantes[$i]['es_representante'] = ($i === $index);
                    }
                } else {
                    $denunciantes[$index]['es_representante'] = false;
                }

                Session::put('denunciantes_sin_reserva', $denunciantes);

                return response()->json([
                    'success' => true,
                    'message' => 'Representante actualizado correctamente',
                    'denunciantes' => $denunciantes
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Denunciante no encontrado'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error actualizando representante: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar representante'
            ], 500);
        }
    }

    /*
|--------------------------------------------------------------------------
| Métodos para Navegación de Denuncia Sin Reserva
|--------------------------------------------------------------------------
*/

    public function denunciaSinReservaUbicacion()
    {
        $denunciantes = Session::get('denunciantes_sin_reserva', []);

        if (empty($denunciantes)) {
            return redirect()->route('denuncia_sin_reserva.denunciante')
                ->with('error', 'Debe registrar al menos un denunciante antes de continuar');
        }

        // Obtener ubicaciones existentes
        $ubicaciones = Session::get('ubicaciones_sin_reserva', []);

        return view('sirdah.denuncia-sin-reserva.ubicacion', compact('ubicaciones'));
    }

    public function denunciaSinReservaProblema()
    {
        $denunciantes = Session::get('denunciantes_sin_reserva', []);
        if (empty($denunciantes)) {
            return redirect()->route('denuncia_sin_reserva.denunciante')
                ->with('error', 'Debe registrar al menos un denunciante antes de continuar');
        }

        $ubicaciones = Session::get('ubicaciones_sin_reserva', []);
        if (empty($ubicaciones)) {
            return redirect()->route('denuncia_sin_reserva.ubicacion')
                ->with('error', 'Debe seleccionar al menos una ubicación primero');
        }

        // Obtener datos del problema ambiental si existen
        $problemaData = Session::get('denuncia_sin_reserva.problema_ambiental', []);

        return view('sirdah.denuncia-sin-reserva.problema-ambiental', compact('problemaData'));
    }

    public function denunciaSinReservaDenunciado()
    {
        // Obtener datos del denunciado si existen
        $denunciadoData = Session::get('denuncia_sin_reserva.denunciado', []);

        return view('sirdah.denuncia-sin-reserva.denunciado', compact('denunciadoData'));
    }

    public function denunciaSinReservaDescribaDenunciado()
    {
        // Obtener datos de descripción del denunciado si existen
        $descripcionData = Session::get('denuncia_sin_reserva.describa_denunciado', []);

        return view('sirdah.denuncia-sin-reserva.describa-denunciado', compact('descripcionData'));
    }

    public function denunciaSinReservaPresuntoResponsable()
    {
        // Obtener datos del presunto responsable si existen
        $responsableData = Session::get('denuncia_sin_reserva.presunto_responsable', []);
        $denunciadoData = Session::get('denuncia_sin_reserva.denunciado', []);
        $tipoPersona = $denunciadoData['tipo_persona'] ?? 'natural';

        return view('sirdah.denuncia-sin-reserva.presunto-responsable', compact('responsableData', 'tipoPersona'));
    }

    public function denunciaSinReservaMediosProbatorios()
    {
        // Obtener datos de medios probatorios si existen
        $mediosData = Session::get('denuncia_sin_reserva.medios_probatorios', []);

        return view('sirdah.denuncia-sin-reserva.medios-probatorios', compact('mediosData'));
    }

    public function denunciaSinReservaVistaPrevia()
    {
        $denunciantes = Session::get('denunciantes_sin_reserva', []);
        $ubicaciones = Session::get('ubicaciones_sin_reserva', []);
        $problemaData = Session::get('denuncia_sin_reserva.problema_ambiental', []);
        $denunciadoData = Session::get('denuncia_sin_reserva.denunciado', []);
        $mediosData = Session::get('denuncia_sin_reserva.medios_probatorios', []);

        return view('sirdah.denuncia-sin-reserva.vista-previa', compact(
            'denunciantes',
            'ubicaciones',
            'problemaData',
            'denunciadoData',
            'mediosData'
        ));
    }

    public function denunciaSinReservaConfirmacion($codigo)
    {
        try {
            Log::info('Buscando denuncia sin reserva con código: ' . $codigo);

            // Buscar denuncia en base de datos con todas las relaciones
            $denuncia = Denuncia::with(['denunciantes', 'ubicaciones', 'presuntoResponsable', 'archivos'])
                ->where('codigo_denuncia', $codigo)
                ->where('tipo_denuncia', 'sin_reserva')
                ->first();

            if (!$denuncia) {
                Log::error('Denuncia sin reserva no encontrada', ['codigo' => $codigo]);
                return redirect()->route('home')->with('error', 'Denuncia no encontrada');
            }

            Log::info('Denuncia encontrada', [
                'id' => $denuncia->id,
                'codigo' => $denuncia->codigo_denuncia,
                'denunciantes_count' => $denuncia->denunciantes->count(),
                'ubicaciones_count' => $denuncia->ubicaciones->count(),
                'archivos_count' => $denuncia->archivos->count()
            ]);

            // Convertir denunciantes a array para la vista
            $denunciantesArray = $denuncia->denunciantes->map(function ($denunciante) {
                return [
                    'id' => $denunciante->id,
                    'tipo' => $denunciante->tipo,
                    'email' => $denunciante->email,
                    'telefono' => $denunciante->telefono,
                    'nombres' => $denunciante->nombres,
                    'apellido_paterno' => $denunciante->apellido_paterno,
                    'apellido_materno' => $denunciante->apellido_materno,
                    'dni' => $denunciante->dni,
                    'razon_social' => $denunciante->razon_social,
                    'ruc' => $denunciante->ruc,
                    'representante_legal' => $denunciante->representante_legal,
                    'direccion' => $denunciante->direccion,
                    'distrito' => $denunciante->distrito,
                    'provincia' => $denunciante->provincia,
                    'departamento' => $denunciante->departamento,
                    'es_representante' => $denunciante->es_representante,
                    'timestamp' => $denunciante->created_at ? $denunciante->created_at->format('Y-m-d H:i:s') : null
                ];
            })->toArray();

            // Convertir ubicaciones a array para la vista
            $ubicacionesArray = $denuncia->ubicaciones->map(function ($ubicacion) {
                return [
                    'id' => $ubicacion->id,
                    'latitud' => $ubicacion->latitud,
                    'longitud' => $ubicacion->longitud,
                    'direccion' => $ubicacion->direccion,
                    'distrito' => $ubicacion->distrito,
                    'provincia' => $ubicacion->provincia,
                    'departamento' => $ubicacion->departamento,
                    'codigo_postal' => $ubicacion->codigo_postal,
                    'tipo_ubicacion' => $ubicacion->tipo_ubicacion,
                    'geocoding_exitoso' => $ubicacion->geocoding_exitoso,
                    'timestamp' => $ubicacion->created_at ? $ubicacion->created_at->format('Y-m-d H:i:s') : null
                ];
            })->toArray();

            // Preparar datos para la vista
            $denunciadoInfo = $this->procesarInfoDenunciado($denuncia);
            $problemaDenuncia = $denuncia->descripcion_problema ?? 'No especificado';
            $mediosProbatoriosInfo = $this->procesarInfoMediosProbatorios($denuncia);

            Log::info(' Datos preparados para vista sin reserva', [
                'codigo' => $codigo,
                'denunciantes_count' => count($denunciantesArray),
                'ubicaciones_count' => count($ubicacionesArray)
            ]);

            return view('sirdah.denuncia-sin-reserva.confirmacion-final', [
                'codigoDenuncia' => $codigo,
                'denunciadoInfo' => $denunciadoInfo,
                'problemaDenuncia' => $problemaDenuncia,
                'mediosProbatoriosInfo' => $mediosProbatoriosInfo,
                'ubicaciones' => $ubicacionesArray,
                'denunciantes' => $denunciantesArray,
                'denuncia' => $denuncia
            ]);
        } catch (\Exception $e) {
            Log::error(' Error en confirmación sin reserva: ' . $e->getMessage(), [
                'codigo' => $codigo,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('home')->with('error', 'Error al cargar la confirmación: ' . $e->getMessage());
        }
    }

/*
|--------------------------------------------------------------------------
| Métodos para Denuncia Anónima
|--------------------------------------------------------------------------
*/

    public function denunciaAnonimaUbicacion()
    {
        // Obtener ubicaciones existentes
        $ubicaciones = Session::get('ubicaciones_anonima', []);

        return view('sirdah.denuncia-anonima.ubicacion', compact('ubicaciones'));
    }

    public function denunciaAnonimaProblema()
    {
        $ubicaciones = Session::get('ubicaciones_anonima', []);
        if (empty($ubicaciones)) {
            return redirect()->route('denuncia_anonima.ubicacion')
                ->with('error', 'Debe seleccionar al menos una ubicación primero');
        }

        // Obtener datos del problema ambiental si existen
        $problemaData = Session::get('denuncia_anonima.problema_ambiental', []);

        return view('sirdah.denuncia-anonima.problema-ambiental', compact('problemaData'));
    }

    public function denunciaAnonymaDenunciado()
    {
        $denunciadoData = Session::get('denuncia_anonima.denunciado', []);
        return view('sirdah.denuncia-anonima.denunciado', compact('denunciadoData'));
    }

    public function denunciaAnonymaPresuntoResponsable()
    {
        $responsableData = Session::get('denuncia_anonima.presunto_responsable', []);
        $denunciadoData = Session::get('denuncia_anonima.denunciado', []);
        $tipoPersona = $denunciadoData['tipo_persona'] ?? 'natural';

        return view('sirdah.denuncia-anonima.presunto-responsable', compact('responsableData', 'tipoPersona'));
    }

    public function denunciaAnonymaDescribaDenunciado()
    {
        $descripcionData = Session::get('denuncia_anonima.describa_denunciado', []);
        return view('sirdah.denuncia-anonima.describa-denunciado', compact('descripcionData'));
    }

    public function denunciaAnonymaMediosProbatorios()
    {
        $mediosData = Session::get('denuncia_anonima.medios_probatorios', []);
        return view('sirdah.denuncia-anonima.medios-probatorios', compact('mediosData'));
    }
    /**
     * Guardar archivo en sesión (medios probatorios)
     */
    public function guardarArchivoEnSesion(Request $request)
    {
        try {
            $request->validate([
                'archivo' => 'required|file|max:2048000', // 2GB máximo
                'tipo_archivo' => 'required|string',
                'nombre_documento' => 'required|string|min:3'
            ]);

            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $archivo = $request->file('archivo');

            // Generar ID único para el archivo
            $archivoId = uniqid('archivo_');

            // Guardar archivo en una ubicación temporal en el storage
            // Se guardará en storage/app/public/temp_uploads
            $rutaTemporal = $archivo->store('public/temp_uploads');

            // Preparar datos del archivo para la sesión
            $archivoData = [
                'id' => $archivoId,
                'tipo' => $request->input('tipo_archivo'),
                'nombre' => $request->input('nombre_documento'),
                'archivo_original' => $archivo->getClientOriginalName(),
                'extension' => $archivo->getClientOriginalExtension(),
                'mime_type' => $archivo->getMimeType(),
                'size' => $archivo->getSize(),
                'size_formatted' => $this->formatFileSize($archivo->getSize()),
                'ruta_temporal' => $rutaTemporal, // Guardamos la ruta temporal
                'timestamp' => now()->format('Y-m-d H:i:s')
            ];

            // Obtener archivos existentes de la sesión
            $sessionKey = 'archivos_medios_probatorios_' . $tipoDenuncia;
            $archivosExistentes = Session::get($sessionKey, []);

            // Agregar nuevo archivo
            $archivosExistentes[] = $archivoData;

            // Guardar en sesión
            Session::put($sessionKey, $archivosExistentes);

            Log::info('Archivo guardado en sesión', [
                'archivo_id' => $archivoId,
                'nombre' => $archivoData['nombre'],
                'tipo' => $archivoData['tipo'],
                'size' => $archivoData['size_formatted'],
                'session_key' => $sessionKey
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Archivo cargado y guardado en sesión',
                'archivo_id' => $archivoId,
                'archivo_data' => [
                    'id' => $archivoData['id'],
                    'tipo' => $archivoData['tipo'],
                    'nombre' => $archivoData['nombre'],
                    'archivo_original' => $archivoData['archivo_original'],
                    'size_formatted' => $archivoData['size_formatted']
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error guardando archivo en sesión: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar archivo: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Obtener archivos de medios probatorios desde sesión
     */
    public function obtenerArchivosDesdeSession(Request $request)
    {
        try {
            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $sessionKey = 'archivos_medios_probatorios_' . $tipoDenuncia;
            $archivos = Session::get($sessionKey, []);

            // Preparar datos para el frontend
            $archivosParaFrontend = array_map(function ($archivo) {
                return [
                    'id' => $archivo['id'],
                    'tipo' => $archivo['tipo'],
                    'nombre' => $archivo['nombre'],
                    'archivo_original' => $archivo['archivo_original'],
                    'size_formatted' => $archivo['size_formatted'],
                    'timestamp' => $archivo['timestamp'],
                    // No se expone la ruta_temporal directamente al frontend por seguridad,
                    // pero se puede añadir si es estrictamente necesario para alguna lógica JS.
                    // 'ruta_temporal' => Storage::url($archivo['ruta_temporal']) // Si necesitas la URL temporal
                ];
            }, $archivos);

            return response()->json([
                'success' => true,
                'archivos' => $archivosParaFrontend,
                'total' => count($archivos)
            ]);
        } catch (\Exception $e) {
            Log::error('Error obteniendo archivos de sesión: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener archivos',
                'archivos' => []
            ], 500);
        }
    }

    /**
     * Eliminar archivo de sesión
     */
    public function eliminarArchivoDeSession(Request $request)
    {
        try {
            $archivoId = $request->input('archivo_id');

            if (!$archivoId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de archivo requerido'
                ], 400);
            }

            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $sessionKey = 'archivos_medios_probatorios_' . $tipoDenuncia;
            $archivos = Session::get($sessionKey, []);

            // Buscar el archivo a eliminar para obtener su ruta temporal
            $archivoAEliminar = null;
            $archivosActualizados = array_filter($archivos, function ($archivo) use ($archivoId, &$archivoAEliminar) {
                if ($archivo['id'] === $archivoId) {
                    $archivoAEliminar = $archivo;
                    return false; // Eliminar este archivo
                }
                return true; // Mantener otros archivos
            });

            // Si se encontró el archivo, eliminarlo del storage
            if ($archivoAEliminar && isset($archivoAEliminar['ruta_temporal'])) {
                Storage::delete($archivoAEliminar['ruta_temporal']);
                Log::info('Archivo temporal eliminado del storage', ['ruta' => $archivoAEliminar['ruta_temporal']]);
            }

            // Reindexar array
            $archivosActualizados = array_values($archivosActualizados);

            // Guardar en sesión
            Session::put($sessionKey, $archivosActualizados);

            Log::info('Archivo eliminado de sesión', [
                'archivo_id' => $archivoId,
                'archivos_restantes' => count($archivosActualizados)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Archivo eliminado correctamente',
                'archivos_restantes' => count($archivosActualizados)
            ]);
        } catch (\Exception $e) {
            Log::error('Error eliminando archivo de sesión: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Formatear tamaño de archivo
     */
    private function formatFileSize($bytes)
    {
        if ($bytes === 0) return '0 Bytes';
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    public function denunciaAnonymaVistaPrevia()
    {
        // Obtener todos los datos de la sesión
        $ubicaciones = Session::get('ubicaciones_anonima', []);
        $denunciaData = [];

        // Obtener todas las secciones guardadas
        $secciones = ['problema_ambiental', 'denunciado', 'describa_denunciado', 'presunto_responsable', 'medios_probatorios'];

        foreach ($secciones as $seccion) {
            $sessionKey = 'denuncia_anonima.' . $seccion;
            $datos = Session::get($sessionKey, []);
            if (!empty($datos)) {
                $denunciaData[$seccion] = $datos;
            }
        }

        // Log para debug
        Log::info('Vista previa - Datos completos:', [
            'ubicaciones_count' => count($ubicaciones),
            'ubicaciones' => $ubicaciones,
            'denuncia_data_keys' => array_keys($denunciaData)
        ]);

        return view('sirdah.denuncia-anonima.vista-previa', [
            'ubicaciones' => $ubicaciones,
            'denunciaData' => $denunciaData
        ]);
    }
    /**
     *  Confirmación 
     */
    public function denunciaAnonymaConfirmacion($codigo)
    {
        try {
            // Buscar denuncia en base de datos
            $denuncia = Denuncia::with(['ubicaciones', 'presuntoResponsable', 'archivos'])
                ->where('codigo_denuncia', $codigo)
                ->where('tipo_denuncia', 'anonima')
                ->first();

            if (!$denuncia) {
                Log::warning('Denuncia anónima no encontrada', ['codigo' => $codigo]);
                return redirect()->route('home')->with('error', 'Denuncia no encontrada');
            }

            // Convertir ubicaciones de Eloquent Collection a array
            $ubicacionesArray = $denuncia->ubicaciones->map(function ($ubicacion) {
                return [
                    'id' => $ubicacion->id,
                    'latitud' => $ubicacion->latitud,
                    'longitud' => $ubicacion->longitud,
                    'direccion' => $ubicacion->direccion,
                    'distrito' => $ubicacion->distrito,
                    'provincia' => $ubicacion->provincia,
                    'departamento' => $ubicacion->departamento,
                    'codigo_postal' => $ubicacion->codigo_postal,
                    'tipo_ubicacion' => $ubicacion->tipo_ubicacion,
                    'geocoding_exitoso' => $ubicacion->geocoding_exitoso,
                    'timestamp' => $ubicacion->created_at ? $ubicacion->created_at->format('Y-m-d H:i:s') : null
                ];
            })->toArray();

            // Preparar datos para la vista
            $denunciadoInfo = $this->procesarInfoDenunciado($denuncia);
            $problemaDenuncia = $denuncia->descripcion_problema ?? 'No especificado';
            $mediosProbatoriosInfo = $this->procesarInfoMediosProbatorios($denuncia);

            Log::info('Confirmación anónima cargada desde BD', [
                'codigo' => $codigo,
                'denuncia_id' => $denuncia->id,
                'ubicaciones_count' => count($ubicacionesArray)
            ]);

            return view('sirdah.denuncia-anonima.confirmacion-final', [
                'codigoDenuncia' => $codigo,
                'denunciadoInfo' => $denunciadoInfo,
                'problemaDenuncia' => $problemaDenuncia,
                'mediosProbatoriosInfo' => $mediosProbatoriosInfo,
                'ubicaciones' => $ubicacionesArray,
                'denuncia' => $denuncia
            ]);
        } catch (\Exception $e) {
            Log::error('Error cargando confirmación anónima: ' . $e->getMessage());
            return redirect()->route('home')->with('error', 'Error al cargar la confirmación');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTODOS PARA UBICACIONES
    |--------------------------------------------------------------------------
    */
    /**
     *  Obtener ubicaciones con mejor preservación de coordenadas
     */
    public function obtenerUbicaciones(Request $request)
    {
        try {
            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $sessionKey = 'ubicaciones_' . $tipoDenuncia;

            Log::info(' Obteniendo ubicaciones desde sesión:', [
                'tipo_denuncia' => $tipoDenuncia,
                'session_key' => $sessionKey
            ]);

            $ubicaciones = Session::get($sessionKey, []);

            Log::info('Datos RAW desde sesión:', [
                'total_ubicaciones' => count($ubicaciones),
                'ubicaciones_raw' => $ubicaciones
            ]);

            // Preservar exactamente los datos como se guardaron
            $ubicacionesFormateadas = array_map(function ($ubicacion, $index) {
                // Log para debugging de cada ubicación
                Log::info("🔍 Procesando ubicación {$index}:", [
                    'ubicacion_raw' => $ubicacion,
                    'latitud_original' => $ubicacion['latitud'] ?? 'NO_EXISTE',
                    'longitud_original' => $ubicacion['longitud'] ?? 'NO_EXISTE',
                    'tipo_latitud' => gettype($ubicacion['latitud'] ?? null),
                    'tipo_longitud' => gettype($ubicacion['longitud'] ?? null)
                ]);

                // Preservar coordenadas exactamente como se guardaron
                $latitud = null;
                $longitud = null;
                $coordenadasIngresadas = false;

                // Verificar si existen coordenadas válidas
                if (isset($ubicacion['latitud']) && isset($ubicacion['longitud'])) {
                    // Verificar que no sean null, vacías o string vacío
                    if (
                        $ubicacion['latitud'] !== null && $ubicacion['latitud'] !== '' &&
                        $ubicacion['longitud'] !== null && $ubicacion['longitud'] !== ''
                    ) {

                        $latitud = is_numeric($ubicacion['latitud']) ? (float)$ubicacion['latitud'] : null;
                        $longitud = is_numeric($ubicacion['longitud']) ? (float)$ubicacion['longitud'] : null;

                        // Solo marcar como ingresadas si ambas son números válidos
                        if ($latitud !== null && $longitud !== null) {
                            $coordenadasIngresadas = true;
                        }
                    }
                }

                // Si existe el campo coordenadas_ingresadas, respetarlo
                if (isset($ubicacion['coordenadas_ingresadas'])) {
                    $coordenadasIngresadas = (bool)$ubicacion['coordenadas_ingresadas'];
                }

                $ubicacionFormateada = [
                    'id' => $ubicacion['id'] ?? uniqid('loc_'),
                    'latitud' => $latitud,
                    'longitud' => $longitud,
                    'direccion' => $ubicacion['direccion'] ?? 'Dirección no especificada',
                    'distrito' => $ubicacion['distrito'] ?? 'HUÁNUCO',
                    'provincia' => $ubicacion['provincia'] ?? 'HUÁNUCO',
                    'departamento' => $ubicacion['departamento'] ?? 'HUÁNUCO',
                    'codigo_postal' => $ubicacion['codigo_postal'] ?? null,
                    'tipo_ubicacion' => $ubicacion['tipo_ubicacion'] ?? 'manual',
                    'geocoding_exitoso' => $ubicacion['geocoding_exitoso'] ?? false,
                    'coordenadas_ingresadas' => $coordenadasIngresadas,
                    'timestamp' => $ubicacion['timestamp'] ?? now()->format('Y-m-d H:i:s')
                ];

                Log::info("Ubicación {$index} formateada:", [
                    'id' => $ubicacionFormateada['id'],
                    'latitud_final' => $ubicacionFormateada['latitud'],
                    'longitud_final' => $ubicacionFormateada['longitud'],
                    'coordenadas_ingresadas' => $ubicacionFormateada['coordenadas_ingresadas'],
                    'tipo_ubicacion' => $ubicacionFormateada['tipo_ubicacion']
                ]);

                return $ubicacionFormateada;
            }, $ubicaciones, array_keys($ubicaciones));

            Log::info('📋 Ubicaciones finales para respuesta:', [
                'total' => count($ubicacionesFormateadas),
                'con_coordenadas' => count(array_filter($ubicacionesFormateadas, function ($u) {
                    return !is_null($u['latitud']) && !is_null($u['longitud']);
                })),
                'ubicaciones_detalle' => array_map(function ($u) {
                    return [
                        'id' => $u['id'],
                        'tipo' => $u['tipo_ubicacion'],
                        'lat' => $u['latitud'],
                        'lng' => $u['longitud'],
                        'coords_ingresadas' => $u['coordenadas_ingresadas']
                    ];
                }, $ubicacionesFormateadas)
            ]);

            return response()->json([
                'success' => true,
                'ubicaciones' => $ubicacionesFormateadas,
                'total' => count($ubicacionesFormateadas),
                'session_key' => $sessionKey,
                'tipo_denuncia' => $tipoDenuncia,
                'debug_info' => [
                    'session_data_exists' => !empty($ubicaciones),
                    'raw_count' => count($ubicaciones),
                    'formatted_count' => count($ubicacionesFormateadas)
                ]
            ]);
        } catch (\Exception $e) {
            Log::error(' Error obteniendo ubicaciones: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener ubicaciones: ' . $e->getMessage(),
                'ubicaciones' => [],
                'total' => 0
            ], 500);
        }
    }
    /**
     * Guardar ubicación con manejo de coordenadas manuales
     */
    public function guardarUbicacion(Request $request)
    {
        try {
            $validated = $request->validate([
                'latitud' => 'nullable|numeric|between:-90,90',
                'longitud' => 'nullable|numeric|between:-180,180',
                'tipo_ubicacion' => 'nullable|string|in:manual,gps,busqueda',
                'tipo_denuncia' => 'nullable|in:anonima,sin_reserva',
                'departamento' => 'nullable|string',
                'provincia' => 'nullable|string',
                'distrito' => 'nullable|string',
                'direccion' => 'nullable|string'
            ]);

            $tipoDenuncia = $validated['tipo_denuncia'] ?? $this->determinarTipoDenuncia($request);
            $tipoUbicacion = $validated['tipo_ubicacion'] ?? 'manual';

            Log::info(' Guardando ubicación - DATOS RECIBIDOS:', [
                'tipo' => $tipoUbicacion,
                'latitud_raw' => $validated['latitud'],
                'longitud_raw' => $validated['longitud'],
                'tipo_latitud' => gettype($validated['latitud']),
                'tipo_longitud' => gettype($validated['longitud']),
                'tipo_denuncia' => $tipoDenuncia
            ]);

            $ubicacionId = uniqid('loc_');

            if ($tipoUbicacion === 'manual') {
                //  Preservar coordenadas con tipos de datos exactos
                $latitud = null;
                $longitud = null;
                $coordenadasIngresadas = false;

                // Procesar latitud
                if (isset($validated['latitud']) && $validated['latitud'] !== null && $validated['latitud'] !== '') {
                    $latitud = (float)$validated['latitud'];
                }

                // Procesar longitud
                if (isset($validated['longitud']) && $validated['longitud'] !== null && $validated['longitud'] !== '') {
                    $longitud = (float)$validated['longitud'];
                }

                // Marcar como ingresadas solo si ambas son válidas
                if ($latitud !== null && $longitud !== null) {
                    $coordenadasIngresadas = true;
                }

                $ubicacionData = [
                    'id' => $ubicacionId,
                    'latitud' => $latitud, // Puede ser null o float
                    'longitud' => $longitud, // Puede ser null o float
                    'direccion' => $validated['direccion'] ?? 'Dirección no especificada',
                    'distrito' => $validated['distrito'] ?? 'HUÁNUCO',
                    'provincia' => $validated['provincia'] ?? 'HUÁNUCO',
                    'departamento' => $validated['departamento'] ?? 'HUÁNUCO',
                    'codigo_postal' => null,
                    'tipo_ubicacion' => 'manual',
                    'geocoding_exitoso' => false,
                    'coordenadas_ingresadas' => $coordenadasIngresadas,
                    'timestamp' => now()->format('Y-m-d H:i:s')
                ];

                Log::info('✅ Ubicación manual PREPARADA para guardar:', [
                    'id' => $ubicacionData['id'],
                    'latitud' => $ubicacionData['latitud'],
                    'longitud' => $ubicacionData['longitud'],
                    'coordenadas_ingresadas' => $ubicacionData['coordenadas_ingresadas'],
                    'tipo_latitud_final' => gettype($ubicacionData['latitud']),
                    'tipo_longitud_final' => gettype($ubicacionData['longitud'])
                ]);
            } else {
                // GPS/BÚSQUEDA: Coordenadas obligatorias
                if (empty($validated['latitud']) || empty($validated['longitud'])) {
                    throw new \Exception('Las coordenadas son obligatorias para ubicaciones GPS/búsqueda');
                }

                $infoGeocodificacion = $this->obtenerDireccionCompleta(
                    $validated['latitud'],
                    $validated['longitud']
                );

                $ubicacionData = [
                    'id' => $ubicacionId,
                    'latitud' => (float)$validated['latitud'],
                    'longitud' => (float)$validated['longitud'],
                    'direccion' => $infoGeocodificacion['direccion'],
                    'distrito' => $infoGeocodificacion['distrito'],
                    'provincia' => $infoGeocodificacion['provincia'],
                    'departamento' => $infoGeocodificacion['departamento'],
                    'codigo_postal' => $infoGeocodificacion['codigo_postal'],
                    'tipo_ubicacion' => $tipoUbicacion,
                    'geocoding_exitoso' => $infoGeocodificacion['success'],
                    'coordenadas_ingresadas' => true,
                    'timestamp' => now()->format('Y-m-d ')
                ];

                $ubicacionData = $this->validarYCorregirUbicacion($ubicacionData);
            }

            // Guardar en sesión con verificación inmediata
            $sessionKey = 'ubicaciones_' . $tipoDenuncia;
            $ubicacionesSession = Session::get($sessionKey, []);

            // Agregar nueva ubicación
            $ubicacionesSession[] = $ubicacionData;

            // Guardar en sesión
            Session::put($sessionKey, $ubicacionesSession);

            // VERIFICACIÓN INMEDIATA
            $verificacion = Session::get($sessionKey, []);
            $ultimaUbicacion = end($verificacion);

            Log::info(' VERIFICACIÓN POST-GUARDADO:', [
                'session_key' => $sessionKey,
                'total_en_sesion' => count($verificacion),
                'ultima_ubicacion' => $ultimaUbicacion,
                'coordenadas_verificadas' => [
                    'latitud' => $ultimaUbicacion['latitud'] ?? 'NO_EXISTE',
                    'longitud' => $ultimaUbicacion['longitud'] ?? 'NO_EXISTE',
                    'tipo_latitud' => gettype($ultimaUbicacion['latitud'] ?? null),
                    'tipo_longitud' => gettype($ultimaUbicacion['longitud'] ?? null),
                    'coordenadas_ingresadas' => $ultimaUbicacion['coordenadas_ingresadas'] ?? false
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ubicación registrada correctamente',
                'ubicacion_id' => $ubicacionId,
                'direccion_completa' => [
                    'direccion' => $ubicacionData['direccion'],
                    'distrito' => $ubicacionData['distrito'],
                    'provincia' => $ubicacionData['provincia'],
                    'departamento' => $ubicacionData['departamento']
                ],
                'coordenadas_exactas' => [
                    'latitud' => $ubicacionData['latitud'],
                    'longitud' => $ubicacionData['longitud'],
                    'fueron_ingresadas' => $ubicacionData['coordenadas_ingresadas']
                ],
                'tipo_guardado' => $tipoUbicacion,
                'debug_info' => [
                    'session_key' => $sessionKey,
                    'total_en_sesion' => count($verificacion),
                    'coordenadas_preservadas' => [
                        'latitud' => $ultimaUbicacion['latitud'],
                        'longitud' => $ultimaUbicacion['longitud']
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            Log::error(' Error guardando ubicación: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar ubicación: ' . $e->getMessage()
            ], 500);
        }
    }

    public function eliminarUbicacion(Request $request, $id)
    {
        try {
            $tipoDenuncia = $this->determinarTipoDenuncia($request);
            $sessionKey = 'ubicaciones_' . $tipoDenuncia;
            $ubicacionesSession = Session::get($sessionKey, []);

            $ubicacionesActualizadas = array_filter($ubicacionesSession, function ($ubicacion) use ($id) {
                return $ubicacion['id'] !== $id;
            });

            Session::put($sessionKey, array_values($ubicacionesActualizadas));

            return response()->json([
                'success' => true,
                'message' => 'Ubicación eliminada de la sesión'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar ubicación: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Obtener dirección completa de distritos de Huánuco
     */
    private function obtenerDireccionCompleta($latitud, $longitud)
    {
        try {
            Log::info('Iniciando geocodificación para Huánuco', [
                'latitud' => $latitud,
                'longitud' => $longitud
            ]);

            // Verificar si las coordenadas están en el rango de Huánuco
            $enRangoHuanuco = $this->verificarRangoHuanuco($latitud, $longitud);

            $url = "https://nominatim.openstreetmap.org/reverse";
            $params = [
                'format' => 'json',
                'lat' => $latitud,
                'lon' => $longitud,
                'zoom' => 18,
                'addressdetails' => 1,
                'accept-language' => 'es',
                'countrycodes' => 'pe'
            ];

            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'SIRDAH-Laravel/1.0 (Sistema Regional de Denuncias Ambientales)',
                    'Accept' => 'application/json'
                ])
                ->get($url, $params);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['address'])) {
                    $address = $data['address'];
                    $displayName = $data['display_name'] ?? '';

                    // Procesar ubicación específicamente para Huánuco
                    $ubicacionProcesada = $this->procesarUbicacionHuanuco($address, $displayName, $latitud, $longitud);

                    $resultado = [
                        'success' => true,
                        'direccion' => $this->construirDireccionEspecifica($address),
                        'distrito' => $ubicacionProcesada['distrito'],
                        'provincia' => $ubicacionProcesada['provincia'],
                        'departamento' => $ubicacionProcesada['departamento'],
                        'codigo_postal' => $address['postcode'] ?? null,
                        'coordenadas' => ['lat' => $latitud, 'lng' => $longitud],
                        'en_rango_huanuco' => $enRangoHuanuco,
                        'datos_originales' => $address // Para debugging
                    ];

                    Log::info('Geocodificación exitosa con mapeo', $resultado);
                    return $resultado;
                }
            }
        } catch (\Exception $e) {
            Log::error('Error en geocodificación: ' . $e->getMessage());
        }

        // Fallback 
        $ubicacionFallback = $this->obtenerUbicacionFallback($latitud, $longitud);

        return [
            'success' => false,
            'direccion' => "Ubicación: {$latitud}, {$longitud}",
            'distrito' => $ubicacionFallback['distrito'],
            'provincia' => $ubicacionFallback['provincia'],
            'departamento' => $ubicacionFallback['departamento'],
            'codigo_postal' => null,
            'coordenadas' => ['lat' => $latitud, 'lng' => $longitud],
            'en_rango_huanuco' => $this->verificarRangoHuanuco($latitud, $longitud)
        ];
    }

    /**
     *Verificar si las coordenadas están en el rango geográfico de Huánuco
     */
    private function verificarRangoHuanuco($latitud, $longitud)
    {
        // Coordenadas aproximadas del departamento de Huánuco
        $rangoHuanuco = [
            'lat_min' => -11.5,
            'lat_max' => -8.5,
            'lng_min' => -77.5,
            'lng_max' => -74.5
        ];

        return ($latitud >= $rangoHuanuco['lat_min'] && $latitud <= $rangoHuanuco['lat_max'] &&
            $longitud >= $rangoHuanuco['lng_min'] && $longitud <= $rangoHuanuco['lng_max']);
    }

    /**
     * Procesamiento de ubicación específico para Huánuco
     */
    private function procesarUbicacionHuanuco($address, $displayName, $latitud, $longitud)
    {
        Log::info('Procesando ubicación con mapeo de Huánuco', [
            'address' => $address,
            'display_name' => $displayName,
            'coordenadas' => [$latitud, $longitud]
        ]);

        // Mapeo completo y actualizado de distritos por provincia en Huánuco
        $mapaDistritosHuanuco = [
                'HUÁNUCO' => [
                'HUÁNUCO',
                'AMARILIS',
                'CHINCHAO',
                'CHURUBAMBA',
                'MARGOS',
                'QUISQUI',
                'SAN FRANCISCO DE CAYRAN',
                'SAN PEDRO DE CHAULAN',
                'SANTA MARÍA DEL VALLE',
                'YARUMAYO',
                'PILLCO MARCA'
            ],
            'AMBO' => [
                'AMBO',
                'CAYNA',
                'COLPAS',
                'CONCHAMARCA',
                'HUACAR',
                'SAN FRANCISCO',
                'SAN RAFAEL',
                'TOMAY KICHWA'
            ],
            'DOS DE MAYO' => [
                'LA UNIÓN',
                'CHUQUIS',
                'MARÍAS',
                'PACHAS',
                'QUIVILLA',
                'RIPAN',
                'SHUNQUI',
                'SILLAPATA',
                'YANAS'
            ],
            'HUACAYBAMBA' => [
                'HUACAYBAMBA',
                'CANCHABAMBA',
                'COCHABAMBA',
                'PINRA'
            ],
            'HUAMALÍES' => [
                'LLATA',
                'ARANCAY',
                'CHAVÍN DE PARIARCA',
                'JACAS GRANDE',
                'JIRCAN',
                'MIRAFLORES',
                'MONZÓN',
                'PUNCHAO',
                'PUÑOS',
                'SINGA',
                'TANTAMAYO'
            ],
            'LEONCIO PRADO' => [
                'RUPA-RUPA',
                'DANIEL ALOMÍAS ROBLES',
                'HERMILIO VALDIZÁN',
                'JOSÉ CRESPO Y CASTILLO',
                'LUYANDO',
                'MARIANO DÁMASO BERAÚN'
            ],
            'MARAÑÓN' => [
                'AUCAYACU',
                'LA MORADA',
                'SANTA ROSA DE ALTO YANAJANCA'
            ],
            'PACHITEA' => [
                'PANAO',
                'CHAGLLA',
                'MOLINO',
                'UMARI'
            ],
            'PUERTO INCA' => [
                'PUERTO INCA',
                'CODO DEL POZUZO',
                'HONORIA',
                'TOURNAVISTA',
                'YUYAPICHIS'
            ],
            'LAURICOCHA' => [
                'JESÚS',
                'BAÑOS',
                'JIVIA',
                'QUEROPALCA',
                'RONDOS',
                'SAN FRANCISCO DE ASÍS',
                'SAN MIGUEL DE CAURI'
            ],
            'YAROWILCA' => [
                'CHAVINILLO',
                'CAHUAC',
                'CHACABAMBA',
                'APARICIO POMARES',
                'JACAS CHICO',
                'OBAS',
                'PAMPAMARCA',
                'CHORAS'
            ]
        ];

        // Mapeo de lugares conocidos con coordenadas aproximadas
        $lugaresConocidos = [
            'TINGO MARÍA' => ['distrito' => 'RUPA-RUPA', 'provincia' => 'LEONCIO PRADO'],
            'TINGO MARIA' => ['distrito' => 'RUPA-RUPA', 'provincia' => 'LEONCIO PRADO'],
            'PAUCARBAMBA' => ['distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO'],
            'CAYHUAYNA' => ['distrito' => 'PILLCO MARCA', 'provincia' => 'HUÁNUCO'],
            'LLICUA' => ['distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO'],
            'FONAVI' => ['distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO'],
            'PAUCARBAMBILLA' => ['distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO']
        ];

        // Extraer todos los posibles nombres de lugares
        $lugaresEncontrados = $this->extraerLugaresDeRespuesta($address, $displayName);

        Log::info('Lugares extraídos de la respuesta', $lugaresEncontrados);

        $distritoEncontrado = null;
        $provinciaEncontrada = null;

        // 1. Buscar en lugares conocidos primero
        foreach ($lugaresEncontrados as $lugar) {
            if (isset($lugaresConocidos[$lugar])) {
                $distritoEncontrado = $lugaresConocidos[$lugar]['distrito'];
                $provinciaEncontrada = $lugaresConocidos[$lugar]['provincia'];
                Log::info("Lugar conocido encontrado: {$lugar} -> {$distritoEncontrado}, {$provinciaEncontrada}");
                break;
            }
        }
        // 2. Si no se encontró en lugares conocidos, buscar en el mapeo de distritos
        if (!$distritoEncontrado) {
            foreach ($mapaDistritosHuanuco as $provincia => $distritos) {
                foreach ($distritos as $distrito) {
                    foreach ($lugaresEncontrados as $lugar) {
                        // Coincidencia exacta
                        if ($lugar === $distrito) {
                            $distritoEncontrado = $distrito;
                            $provinciaEncontrada = $provincia;
                            Log::info("Coincidencia exacta: {$lugar} -> {$distrito}, {$provincia}");
                            break 3;
                        }

                        // Coincidencia parcial (mínimo 4 caracteres)
                        if (
                            strlen($lugar) >= 4 &&
                            (strpos($lugar, $distrito) !== false || strpos($distrito, $lugar) !== false)
                        ) {
                            $distritoEncontrado = $distrito;
                            $provinciaEncontrada = $provincia;
                            Log::info("Coincidencia parcial: {$lugar} -> {$distrito}, {$provincia}");
                            break 3;
                        }
                    }
                }
            }
        }

        // 3. Buscar por provincia si no se encontró distrito
        if (!$distritoEncontrado) {
            foreach ($lugaresEncontrados as $lugar) {
                if (isset($mapaDistritosHuanuco[$lugar])) {
                    $provinciaEncontrada = $lugar;
                    $distritoEncontrado = $mapaDistritosHuanuco[$lugar][0]; // Primer distrito de la provincia
                    Log::info("Provincia encontrada: {$lugar}, asignando distrito principal: {$distritoEncontrado}");
                    break;
                }
            }
        }

        // 4. Mapeo por coordenadas aproximadas si aún no se encuentra
        if (!$distritoEncontrado) {
            $ubicacionPorCoordenadas = $this->determinarUbicacionPorCoordenadas($latitud, $longitud);
            if ($ubicacionPorCoordenadas) {
                $distritoEncontrado = $ubicacionPorCoordenadas['distrito'];
                $provinciaEncontrada = $ubicacionPorCoordenadas['provincia'];
                Log::info("Ubicación determinada por coordenadas: {$distritoEncontrado}, {$provinciaEncontrada}");
            }
        }

        // Resultado final con valores por defecto si es necesario
        $resultado = [
            'distrito' => $distritoEncontrado ?: 'HUÁNUCO',
            'provincia' => $provinciaEncontrada ?: 'HUÁNUCO',
            'departamento' => 'HUÁNUCO'
        ];

        Log::info('Resultado final del mapeo ', $resultado);
        return $resultado;
    }

    /**
     * Extraer lugares de la respuesta de geocodificación
     */
    private function extraerLugaresDeRespuesta($address, $displayName)
    {
        $lugares = [];

        // Extraer de todos los campos del address
        foreach ($address as $key => $value) {
            if (is_string($value) && !empty(trim($value))) {
                $lugar = strtoupper(trim($value));
                if (!$this->esTerminoGenerico($lugar) && strlen($lugar) >= 3) {
                    $lugares[] = $lugar;
                }
            }
        }

        // Extraer del display_name
        if (!empty($displayName)) {
            $partesDisplay = explode(',', $displayName);
            foreach ($partesDisplay as $parte) {
                $lugar = strtoupper(trim($parte));
                if (
                    !empty($lugar) && !$this->esTerminoGenerico($lugar) &&
                    strlen($lugar) >= 3 && !in_array($lugar, $lugares)
                ) {
                    $lugares[] = $lugar;
                }
            }
        }

        return array_unique($lugares);
    }

    /**
     * Determinar ubicación por coordenadas aproximadas
     */
    private function determinarUbicacionPorCoordenadas($latitud, $longitud)
    {
        // Coordenadas aproximadas de centros urbanos principales de Huánuco
        $centrosUrbanos = [
            // Ciudad de Huánuco
            ['lat' => -9.9306, 'lng' => -76.2422, 'distrito' => 'HUÁNUCO', 'provincia' => 'HUÁNUCO', 'radio' => 0.05],
            // Amarilis
            ['lat' => -9.9500, 'lng' => -76.2300, 'distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO', 'radio' => 0.03],
            // Pillco Marca
            ['lat' => -9.8800, 'lng' => -76.2100, 'distrito' => 'PILLCO MARCA', 'provincia' => 'HUÁNUCO', 'radio' => 0.03],
            // Tingo María
            ['lat' => -9.2781, 'lng' => -76.0644, 'distrito' => 'RUPA-RUPA', 'provincia' => 'LEONCIO PRADO', 'radio' => 0.05],
            // Ambo
            ['lat' => -10.1394, 'lng' => -76.2069, 'distrito' => 'AMBO', 'provincia' => 'AMBO', 'radio' => 0.03],
            // La Unión (Dos de Mayo)
            ['lat' => -9.8333, 'lng' => -76.8000, 'distrito' => 'LA UNIÓN', 'provincia' => 'DOS DE MAYO', 'radio' => 0.03],
            // Llata (Huamalíes)
            ['lat' => -9.5500, 'lng' => -76.8667, 'distrito' => 'LLATA', 'provincia' => 'HUAMALÍES', 'radio' => 0.03],
            // Panao (Pachitea)
            ['lat' => -9.3500, 'lng' => -76.0833, 'distrito' => 'PANAO', 'provincia' => 'PACHITEA', 'radio' => 0.03]
        ];

        foreach ($centrosUrbanos as $centro) {
            $distancia = sqrt(pow($latitud - $centro['lat'], 2) + pow($longitud - $centro['lng'], 2));

            if ($distancia <= $centro['radio']) {
                Log::info("📍 Ubicación determinada por proximidad a {$centro['distrito']}", [
                    'distancia' => $distancia,
                    'radio' => $centro['radio']
                ]);

                return [
                    'distrito' => $centro['distrito'],
                    'provincia' => $centro['provincia']
                ];
            }
        }

        return null;
    }

    /**
     * Obtener ubicación fallback basada en coordenadas
     */
    private function obtenerUbicacionFallback($latitud, $longitud)
    {
        // Verificar si está en rango de Huánuco
        if ($this->verificarRangoHuanuco($latitud, $longitud)) {
            // Intentar determinar por coordenadas
            $ubicacionPorCoordenadas = $this->determinarUbicacionPorCoordenadas($latitud, $longitud);

            if ($ubicacionPorCoordenadas) {
                return [
                    'distrito' => $ubicacionPorCoordenadas['distrito'],
                    'provincia' => $ubicacionPorCoordenadas['provincia'],
                    'departamento' => 'HUÁNUCO'
                ];
            }

            // Si está en Huánuco pero no se puede determinar específicamente
            return [
                'distrito' => 'HUÁNUCO',
                'provincia' => 'HUÁNUCO',
                'departamento' => 'HUÁNUCO'
            ];
        }

        // Si está fuera de Huánuco, no asumir valores
        return [
            'distrito' => null,
            'provincia' => null,
            'departamento' => null
        ];
    }

    /**
     * Construir dirección específica sin valores genéricos
     */
    private function construirDireccionEspecifica($address)
    {
        $partes = [];

        // Orden de prioridad para direcciones específicas
        $camposOrdenados = [
            'house_number',
            'road',
            'pedestrian',
            'footway',
            'neighbourhood',
            'suburb',
            'hamlet',
            'village'
        ];

        foreach ($camposOrdenados as $campo) {
            if (!empty($address[$campo])) {
                $valor = trim($address[$campo]);
                if (!$this->esTerminoGenerico($valor) && strlen($valor) > 2) {
                    $partes[] = $valor;
                }
            }
        }

        $direccion = !empty($partes) ? implode(', ', $partes) : 'Ubicación específica';

        Log::info(' Dirección específica construida', [
            'partes_usadas' => $partes,
            'direccion_final' => $direccion
        ]);

        return $direccion;
    }
    /**
     * Validar ubicación con mejor lógica
     */
    private function validarYCorregirUbicacion($ubicacionData)
    {
        Log::info('Validando ubicación con lógica', $ubicacionData);

        // Correcciones específicas conocidas
        $correcciones = [
            'PAUCARBAMBA' => ['distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO'],
            'TINGO MARIA' => ['distrito' => 'RUPA-RUPA', 'provincia' => 'LEONCIO PRADO'],
            'TINGO MARÍA' => ['distrito' => 'RUPA-RUPA', 'provincia' => 'LEONCIO PRADO'],
            'CAYHUAYNA' => ['distrito' => 'PILLCO MARCA', 'provincia' => 'HUÁNUCO'],
            'LLICUA' => ['distrito' => 'AMARILIS', 'provincia' => 'HUÁNUCO'],
        ];

        // Aplicar correcciones si es necesario
        if (!empty($ubicacionData['distrito']) && isset($correcciones[$ubicacionData['distrito']])) {
            $correccion = $correcciones[$ubicacionData['distrito']];
            $ubicacionData['distrito'] = $correccion['distrito'];
            $ubicacionData['provincia'] = $correccion['provincia'];
            $ubicacionData['departamento'] = 'HUÁNUCO';

            Log::info(" Corrección aplicada para: {$ubicacionData['distrito']}");
        }

        // Solo asignar departamento por defecto si tenemos provincia válida de Huánuco
        if (
            empty($ubicacionData['departamento']) &&
            !empty($ubicacionData['provincia']) &&
            $this->esProvinciaDeHuanuco($ubicacionData['provincia'])
        ) {
            $ubicacionData['departamento'] = 'HUÁNUCO';
            Log::info(' Departamento asignado como HUÁNUCO basado en provincia válida');
        }

        Log::info('Ubicación validada', $ubicacionData);
        return $ubicacionData;
    }
    /**
     * Método para validar datos del formulario manual antes de guardar
     */
    public function validarUbicacionManual(Request $request)
    {
        try {
            $validated = $request->validate([
                'departamento' => 'required|string',
                'provincia' => 'required|string',
                'distrito' => 'required|string',
                'direccion' => 'nullable|string',
                'latitud' => 'nullable|numeric|between:-90,90',
                'longitud' => 'nullable|numeric|between:-180,180'
            ]);

            // Validar que si se proporciona una coordenada, se proporcione la otra
            $tieneLatitud = !empty($validated['latitud']);
            $tieneLongitud = !empty($validated['longitud']);

            if (($tieneLatitud && !$tieneLongitud) || (!$tieneLatitud && $tieneLongitud)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Si ingresa coordenadas, debe completar tanto latitud como longitud'
                ], 400);
            }

            // Validar rangos específicos para Perú/Huánuco si se proporcionan coordenadas
            if ($tieneLatitud && $tieneLongitud) {
                $lat = (float)$validated['latitud'];
                $lng = (float)$validated['longitud'];

                // Rango aproximado de Perú
                if ($lat < -18.5 || $lat > -0.5 || $lng < -81.5 || $lng > -68.5) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Las coordenadas parecen estar fuera del territorio peruano. Verifique los valores.',
                        'warning' => true
                    ], 400);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Datos válidos',
                'coordenadas_completas' => $tieneLatitud && $tieneLongitud,
                'datos_validados' => [
                    'departamento' => $validated['departamento'],
                    'provincia' => $validated['provincia'],
                    'distrito' => $validated['distrito'],
                    'direccion' => $validated['direccion'],
                    'latitud' => $tieneLatitud ? (float)$validated['latitud'] : null,
                    'longitud' => $tieneLongitud ? (float)$validated['longitud'] : null
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Verificar si es una provincia de Huánuco
     */
    private function esProvinciaDeHuanuco($provincia)
    {
        $provinciasHuanuco = [
            'HUÁNUCO',
            'HUANUCO',
            'AMBO',
            'DOS DE MAYO',
            'HUACAYBAMBA',
            'HUAMALÍES',
            'HUAMALIES',
            'LEONCIO PRADO',
            'MARAÑÓN',
            'MARANON',
            'PACHITEA',
            'PUERTO INCA',
            'LAURICOCHA',
            'YAROWILCA'
        ];

        return in_array(strtoupper($provincia), $provinciasHuanuco);
    }
    /**
     * Verificar términos genéricos
     */
    private function esTerminoGenerico($termino)
    {
        $terminosGenericos = [
            'PERU',
            'PERÚ',
            'SOUTH AMERICA',
            'AMERICA DEL SUR',
            'REGION',
            'PROVINCIA',
            'DISTRITO',
            'DEPARTAMENTO',
            'UNNAMED ROAD',
            'ROAD',
            'STREET',
            'AVENUE',
            'HUÁNUCO REGION',
            'HUANUCO REGION'
        ];

        return in_array(strtoupper($termino), $terminosGenericos);
    }
    /*
|--------------------------------------------------------------------------
| Métodos de Utilidad
|--------------------------------------------------------------------------
*/
    private function determinarTipoDenuncia(Request $request)
    {
        $url = $request->url();
        $referer = $request->header('referer', '');

        if (strpos($url, 'denuncia-anonima') !== false || strpos($referer, 'denuncia-anonima') !== false) {
            return 'anonima';
        } elseif (strpos($url, 'denuncia-sin-reserva') !== false || strpos($referer, 'denuncia-sin-reserva') !== false) {
            return 'sin_reserva';
        }

        return 'anonima'; 
    }

    private function determinarSeccion(Request $request)
    {
        $url = $request->url();
        $referer = $request->header('referer', '');
        $seccionInput = $request->input('seccion');

        if ($seccionInput) {
            return $seccionInput;
        }

        $urlCompleta = $url . ' ' . $referer;

        // Determinar por URL
        if (strpos($urlCompleta, 'problema-ambiental') !== false || strpos($urlCompleta, 'problema') !== false) {
            return 'problema_ambiental';
        } elseif (strpos($urlCompleta, 'describa-denunciado') !== false) {
            return 'describa_denunciado';
        } elseif (strpos($urlCompleta, 'presunto-responsable') !== false) {
            return 'presunto_responsable';
        } elseif (strpos($urlCompleta, 'medios-probatorios') !== false) {
            return 'medios_probatorios';
        } elseif (strpos($urlCompleta, 'denunciado') !== false) {
            return 'denunciado';
        }

        Log::info('Sección determinada como general', [
            'url' => $url,
            'referer' => $referer
        ]);

        return 'general';
    }

    private function limpiarTodasLasSesiones()
    {
        // Limpiar todas las sesiones relacionadas con denuncias
        $sessionKeys = [
            'ubicaciones_anonima',
            'ubicaciones_sin_reserva',
            'denunciantes_sin_reserva',
            'denuncia_anonima.problema_ambiental',
            'denuncia_anonima.denunciado',
            'denuncia_anonima.describa_denunciado',
            'denuncia_anonima.presunto_responsable',
            'denuncia_anonima.medios_probatorios',
            'denuncia_sin_reserva.problema_ambiental',
            'denuncia_sin_reserva.denunciado',
            'denuncia_sin_reserva.describa_denunciado',
            'denuncia_sin_reserva.presunto_responsable',
            'denuncia_sin_reserva.medios_probatorios',
            'archivos_medios_probatorios_anonima', 
            'archivos_medios_probatorios_sin_reserva' 
        ];

        Session::forget($sessionKeys);

        // También limpiar cualquier archivo temporal restante en el directorio temp_uploads
        // Esto es una medida de seguridad para cargas abandonadas.
        $tempUploadsDir = 'public/temp_uploads';
        if (Storage::exists($tempUploadsDir)) {
            $files = Storage::files($tempUploadsDir);
            foreach ($files as $file) {
                // Opcional: Añadir lógica para eliminar solo archivos más antiguos de X horas/días
                // Por ahora, se eliminan todos.
                Storage::delete($file);
            }
            Log::info('Archivos temporales de carga limpiados de: ' . $tempUploadsDir);
        }

        Log::info('Todas las sesiones de denuncia han sido limpiadas');
    }

    /*
|--------------------------------------------------------------------------
| Métodos Adicionales 
|--------------------------------------------------------------------------
*/    /**
     * Convierte una imagen a Base64 para usar en PDFs
     */
    private function getImageAsBase64($imagePath)
    {
        $fullPath = public_path($imagePath);

        if (file_exists($fullPath)) {
            $imageData = base64_encode(file_get_contents($fullPath));
            $imageType = pathinfo($fullPath, PATHINFO_EXTENSION);

            $mimeTypes = [
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml'
            ];

            $mimeType = $mimeTypes[strtolower($imageType)] ?? 'image/png';

            return 'data:' . $mimeType . ';base64,' . $imageData;
        }

        return null;
    }

    /**
     *  Método para descargar PDF anónimo con Snappy
     */
    public function descargarPDF($codigoDenuncia)
    {
        try {
            Log::info('Iniciando generación de PDF con Snappy para denuncia:', ['codigo' => $codigoDenuncia]);

            $denuncia = Denuncia::with(['ubicaciones', 'presuntoResponsable', 'archivos'])
                ->where('codigo_denuncia', $codigoDenuncia)
                ->first();

            if (!$denuncia) {
                Log::warning('Denuncia no encontrada para generar PDF', ['codigo' => $codigoDenuncia]);
                return response()->json([
                    'success' => false,
                    'message' => 'Denuncia no encontrada.'
                ], 404);
            }

            $ubicacionesArray = $denuncia->ubicaciones->map(function ($ubicacion) {
                return [
                    'latitud' => $ubicacion->latitud,
                    'longitud' => $ubicacion->longitud,
                    'direccion' => $ubicacion->direccion,
                    'distrito' => $ubicacion->distrito,
                    'provincia' => $ubicacion->provincia,
                    'departamento' => $ubicacion->departamento,
                    'codigo_postal' => $ubicacion->codigo_postal,
                    'timestamp' => $ubicacion->created_at ? $ubicacion->created_at->format('Y-m-d H:i:s') : null
                ];
            })->toArray();

            $denunciadoInfo = $this->procesarInfoDenunciado($denuncia);
            $problemaDenuncia = $denuncia->descripcion_problema ?? 'No especificado';
            $mediosProbatoriosInfo = $this->procesarInfoMediosProbatorios($denuncia);
            $logoBase64 = $this->getImageAsBase64('images/logo2.png');

            $pdf = PDF::loadView('pdfs.denuncia-anonima', [
                'codigoDenuncia' => $codigoDenuncia,
                'denunciadoInfo' => $denunciadoInfo,
                'problemaDenuncia' => $problemaDenuncia,
                'mediosProbatoriosInfo' => $mediosProbatoriosInfo,
                'ubicaciones' => $ubicacionesArray,
                'denuncia' => $denuncia,
                'logoBase64' => $logoBase64,
            ]);

            $pdf->setOptions([
                'page-size' => 'A4',
                'orientation' => 'Portrait',
                'margin-top' => '20mm',
                'margin-right' => '15mm',
                'margin-bottom' => '20mm',
                'margin-left' => '15mm',
                'encoding' => 'UTF-8',
                'javascript-delay' => 1000,
                'no-stop-slow-scripts' => true,
                'enable-local-file-access' => true,
                'disable-smart-shrinking' => true,
                'print-media-type' => true,
                'dpi' => 300,
            ]);

            $filename = 'denuncia_anonima_' . $codigoDenuncia . '.pdf';
            Log::info('PDF con Snappy generado exitosamente', ['filename' => $filename]);
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error al generar PDF con Snappy: ' . $e->getMessage(), [
                'codigo' => $codigoDenuncia,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Descargar PDF  para denuncia sin reserva con Snappy
     */
    public function descargarPDFSinReserva($codigoDenuncia)
    {
        try {
            Log::info('Iniciando generación de PDF sin reserva con Snappy:', ['codigo' => $codigoDenuncia]);

            $denuncia = Denuncia::with(['denunciantes', 'ubicaciones', 'presuntoResponsable', 'archivos'])
                ->where('codigo_denuncia', $codigoDenuncia)
                ->where('tipo_denuncia', 'sin_reserva')
                ->first();

            if (!$denuncia) {
                Log::warning('Denuncia sin reserva no encontrada para generar PDF', ['codigo' => $codigoDenuncia]);
                return response()->json([
                    'success' => false,
                    'message' => 'Denuncia no encontrada.'
                ], 404);
            }

            $denunciantesArray = $denuncia->denunciantes->map(function ($denunciante) {
                return [
                    'tipo' => $denunciante->tipo,
                    'email' => $denunciante->email,
                    'telefono' => $denunciante->telefono,
                    'nombres' => $denunciante->nombres,
                    'apellido_paterno' => $denunciante->apellido_paterno,
                    'apellido_materno' => $denunciante->apellido_materno,
                    'dni' => $denunciante->dni,
                    'edad' => $denunciante->edad,
                    'genero' => $denunciante->genero,
                    'razon_social' => $denunciante->razon_social,
                    'ruc' => $denunciante->ruc,
                    'representante_legal' => $denunciante->representante_legal,
                    'direccion' => $denunciante->direccion,
                    'distrito' => $denunciante->distrito,
                    'provincia' => $denunciante->provincia,
                    'departamento' => $denunciante->departamento,
                    'es_representante' => $denunciante->es_representante
                ];
            })->toArray();

            $ubicacionesArray = $denuncia->ubicaciones->map(function ($ubicacion) {
                return [
                    'latitud' => $ubicacion->latitud,
                    'longitud' => $ubicacion->longitud,
                    'direccion' => $ubicacion->direccion,
                    'distrito' => $ubicacion->distrito,
                    'provincia' => $ubicacion->provincia,
                    'departamento' => $ubicacion->departamento,
                    'codigo_postal' => $ubicacion->codigo_postal,
                    'timestamp' => $ubicacion->created_at ? $ubicacion->created_at->format('Y-m-d H:i:s') : null
                ];
            })->toArray();

            $denunciadoInfo = $this->procesarInfoDenunciado($denuncia);
            $problemaDenuncia = $denuncia->descripcion_problema ?? 'No especificado';
            $mediosProbatoriosInfo = $this->procesarInfoMediosProbatorios($denuncia);
            $logoBase64 = $this->getImageAsBase64('images/logo2.png');

            $pdf = PDF::loadView('pdfs.denuncia-sin-reserva', [
                'codigoDenuncia' => $codigoDenuncia,
                'denunciadoInfo' => $denunciadoInfo,
                'problemaDenuncia' => $problemaDenuncia,
                'mediosProbatoriosInfo' => $mediosProbatoriosInfo,
                'ubicaciones' => $ubicacionesArray,
                'denunciantes' => $denunciantesArray,
                'denuncia' => $denuncia,
                'logoBase64' => $logoBase64,
            ]);

            $pdf->setOptions([
                'page-size' => 'A4',
                'orientation' => 'Portrait',
                'margin-top' => '20mm',
                'margin-right' => '15mm',
                'margin-bottom' => '20mm',
                'margin-left' => '15mm',
                'encoding' => 'UTF-8',
                'javascript-delay' => 1000,
                'no-stop-slow-scripts' => true,
                'enable-local-file-access' => true,
                'disable-smart-shrinking' => true,
                'print-media-type' => true,
                'dpi' => 300,
            ]);

            $filename = 'denuncia_sin_reserva_' . $codigoDenuncia . '.pdf';
            Log::info('PDF sin reserva con Snappy generado exitosamente', ['filename' => $filename]);
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Error al generar PDF sin reserva con Snappy: ' . $e->getMessage(), [
                'codigo' => $codigoDenuncia,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Enviar denuncia anónima y guardar en base de datos
     */
    public function enviarDenunciaAnonima(Request $request)
    {
        try {
            Log::info(' Iniciando envío de denuncia anónima');

            DB::beginTransaction();

            // Generar código único de denuncia
            $codigo = $this->generarCodigoDenuncia();

            // Obtener todos los datos de la sesión
            $ubicaciones = Session::get('ubicaciones_anonima', []);
            $denunciaData = $this->obtenerTodosLosDatosDenuncia('anonima');

            // Crear la denuncia principal
            $denuncia = $this->crearDenunciaPrincipal($codigo, 'anonima', $denunciaData);

            // Guardar ubicaciones
            $this->guardarUbicaciones($denuncia->id, $ubicaciones);

            // Guardar presunto responsable si existe
            $this->guardarPresuntoResponsable($denuncia->id, $denunciaData); // Modificado: Pasar $denunciaData

            // Guardar archivos de medios probatorios (pasar $codigo a este método)
            $this->guardarArchivosMediosProbatorios($denuncia->id, 'anonima', $codigo); // Pasar $codigo

            DB::commit();

            // Limpiar sesiones después de guardar exitosamente
            $this->limpiarSesionesDenuncia('anonima');

            Log::info('✅ Denuncia anónima guardada exitosamente', [
                'codigo' => $codigo,
                'denuncia_id' => $denuncia->id
            ]);

            return response()->json([
                'success' => true,
                'codigo' => $codigo,
                'message' => 'Denuncia registrada exitosamente en la base de datos',
                'redirect_url' => route('denuncia_anonima.confirmacion', $codigo)
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error(' Error enviando denuncia anónima: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la denuncia: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Enviar denuncia sin reserva y guardar en base de datos
     */
    public function enviarDenunciaSinReserva(Request $request)
    {
        try {
            Log::info('🚀 Iniciando envío de denuncia sin reserva');

            DB::beginTransaction();

            // Generar código único de denuncia
            $codigo = $this->generarCodigoDenuncia(); // Usar el nuevo método

            // Obtener todos los datos de la sesión
            $denunciantes = Session::get('denunciantes_sin_reserva', []);
            $ubicaciones = Session::get('ubicaciones_sin_reserva', []);
            $denunciaData = $this->obtenerTodosLosDatosDenuncia('sin_reserva');

            // Validar que existan denunciantes
            if (empty($denunciantes)) {
                throw new \Exception('No se encontraron denunciantes registrados');
            }

            // Crear la denuncia principal
            $denuncia = $this->crearDenunciaPrincipal($codigo, 'sin_reserva', $denunciaData);

            // Guardar denunciantes
            $this->guardarDenunciantes($denuncia->id, $denunciantes);

            // Guardar ubicaciones
            $this->guardarUbicaciones($denuncia->id, $ubicaciones);

            // Guardar presunto responsable si existe
            $this->guardarPresuntoResponsable($denuncia->id, $denunciaData); // Modificado: Pasar $denunciaData

            // Guardar archivos de medios probatorios (pasar $codigo a este método)
            $this->guardarArchivosMediosProbatorios($denuncia->id, 'sin_reserva', $codigo); // Pasar $codigo

            DB::commit();

            // Limpiar sesiones después de guardar exitosamente
            $this->limpiarSesionesDenuncia('sin_reserva');

            Log::info(' Denuncia sin reserva guardada exitosamente', [
                'codigo' => $codigo,
                'denuncia_id' => $denuncia->id,
                'denunciantes_count' => count($denunciantes)
            ]);

            return response()->json([
                'success' => true,
                'codigo' => $codigo,
                'message' => 'Denuncia registrada exitosamente en la base de datos',
                'redirect_url' => route('denuncia_sin_reserva.confirmacion', $codigo)
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error(' Error enviando denuncia sin reserva: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la denuncia: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Crear denuncia principal en la base de datos
     */
    private function crearDenunciaPrincipal($codigo, $tipoDenuncia, $denunciaData)
    {
        $problemaData = $denunciaData['problema_ambiental'] ?? [];
        $denunciadoData = $denunciaData['denunciado'] ?? [];
        $mediosData = $denunciaData['medios_probatorios'] ?? [];

        $denuncia = Denuncia::create([
            'codigo_denuncia' => $codigo,
            'tipo_denuncia' => $tipoDenuncia,
            'estado' => 'registrada',
            'descripcion_problema' => $problemaData['descripcion_problema'] ?? null,
            'tipo_problema' => $problemaData['tipo_problema'] ?? null,
            'observaciones_adicionales' => $problemaData['observaciones_adicionales'] ?? null,
            'identifico_causante' => $denunciadoData['identifico_causante'] ?? null,
            'conoce_dni_ruc' => $denunciadoData['conoce_dni_ruc'] ?? null,
            'tipo_persona' => $denunciadoData['tipo_persona'] ?? null,
            'cuenta_medios_probatorios' => $mediosData['cuenta_medios_probatorios'] ?? null,
            'total_archivos' => $mediosData['total_archivos'] ?? 0,
            'datos_completos' => $denunciaData // Guardar todos los datos como JSON
        ]);

        Log::info('📝 Denuncia principal creada', [
            'id' => $denuncia->id,
            'codigo' => $codigo,
            'tipo' => $tipoDenuncia
        ]);

        return $denuncia;
    }
    /**
     * Guardar denunciantes en la base de datos
     */
    private function guardarDenunciantes($denunciaId, $denunciantes)
    {
        foreach ($denunciantes as $denuncianteData) {
            // Lógica para procesar el campo 'edad' antes de la inserción
            if (isset($denuncianteData['edad'])) {
                $edadValue = $denuncianteData['edad'];
                if (is_string($edadValue)) {
                    // Intentar extraer el primer número de la cadena (ej. "Entre 21 y 30 años" -> 21)
                    preg_match('/\d+/', $edadValue, $matches);
                    if (!empty($matches)) {
                        $denuncianteData['edad'] = (int)$matches[0];
                    } else {
                        // Si no se encuentra ningún número, establecer a null
                        $denuncianteData['edad'] = null;
                        Log::warning('Edad no numérica detectada y no se pudo extraer un número en guardarDenunciantes', ['edad_original' => $edadValue]);
                    }
                } elseif (!is_numeric($edadValue)) {
                    // Si no es una cadena y no es numérico (ej. un array o objeto), establecer a null
                    $denuncianteData['edad'] = null;
                    Log::warning('Tipo de dato de edad inesperado en guardarDenunciantes, se estableció a null', ['edad_original' => $edadValue, 'tipo' => gettype($edadValue)]);
                }
            }

            Denunciante::create([
                'denuncia_id' => $denunciaId,
                'tipo' => $denuncianteData['tipo'],
                'email' => $denuncianteData['email'],
                'telefono' => $denuncianteData['celular'] ?? null,
                'nombres' => $denuncianteData['nombres'] ?? null,
                'apellido_paterno' => $denuncianteData['apellido_paterno'] ?? null,
                'apellido_materno' => $denuncianteData['apellido_materno'] ?? null,
                'dni' => $denuncianteData['dni'] ?? null,
                'edad' => $denuncianteData['edad'] ?? null,
                'genero' => $denuncianteData['genero'] ?? null,
                'razon_social' => $denuncianteData['razon_social'] ?? null,
                'ruc' => $denuncianteData['ruc'] ?? null,
                'representante_legal' => $denuncianteData['representante_legal'] ?? null,
                'direccion' => $denuncianteData['direccion'] ?? null,
                'distrito' => $denuncianteData['distrito'] ?? null,
                'provincia' => $denuncianteData['provincia'] ?? null,
                'departamento' => $denuncianteData['departamento'] ?? null,
                'es_representante' => $denuncianteData['es_representante'] ?? false
            ]);
        }

        Log::info('👥 Denunciantes guardados', [
            'denuncia_id' => $denunciaId,
            'count' => count($denunciantes)
        ]);
    }
    /**
     * Guardar ubicaciones en base de datos con validación
     */
    private function guardarUbicaciones($denunciaId, $ubicaciones)
    {
        foreach ($ubicaciones as $ubicacionData) {
            try {
                // Validar y corregir cada ubicación antes de guardar en BD
                $ubicacionValidada = $this->validarYCorregirUbicacion($ubicacionData);

                $ubicacionCreada = Ubicacion::create([
                    'denuncia_id' => $denunciaId,
                    'latitud' => $ubicacionValidada['latitud'],
                    'longitud' => $ubicacionValidada['longitud'],
                    'direccion' => $ubicacionValidada['direccion'] ?? 'Dirección no especificada',
                    'distrito' => $ubicacionValidada['distrito'],
                    'provincia' => $ubicacionValidada['provincia'],
                    'departamento' => $ubicacionValidada['departamento'],
                    'codigo_postal' => $ubicacionValidada['codigo_postal'] ?? null,
                    'tipo_ubicacion' => $ubicacionValidada['tipo_ubicacion'] ?? 'manual',
                    'geocoding_exitoso' => $ubicacionValidada['geocoding_exitoso'] ?? false
                ]);

                Log::info('✅ Ubicación guardada en BD con validación', [
                    'ubicacion_id' => $ubicacionCreada->id,
                    'direccion' => $ubicacionCreada->direccion,
                    'distrito' => $ubicacionCreada->distrito,
                    'provincia' => $ubicacionCreada->provincia,
                    'departamento' => $ubicacionCreada->departamento
                ]);
            } catch (\Exception $e) {
                Log::error(' Error guardando ubicación en BD: ' . $e->getMessage(), [
                    'ubicacion_data' => $ubicacionData,
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }
        }

        Log::info(' Todas las ubicaciones guardadas correctamente con validación', [
            'denuncia_id' => $denunciaId,
            'total_ubicaciones' => count($ubicaciones)
        ]);
    }

    /**
     * Guardar presunto responsable en la base de datos
     */
    private function guardarPresuntoResponsable(int $denunciaId, array $denunciaData)
    {
        $denunciadoDecision = $denunciaData['denunciado'] ?? [];
        $datosResponsable = [];

        // Solo proceder si el causante fue identificado
        if (!isset($denunciadoDecision['identifico_causante']) || $denunciadoDecision['identifico_causante'] === 'no') {
            Log::info('No se guarda PresuntoResponsable porque no se identificó al causante.');
            return;
        }

        // Caso: Causante identificado
        if ($denunciadoDecision['identifico_causante'] === 'si') {
            // Sub-caso: DNI/RUC es conocido (datos de búsqueda API)
            if (isset($denunciadoDecision['conoce_dni_ruc']) && $denunciadoDecision['conoce_dni_ruc'] === 'si') {
                $apiDataFromSession = $denunciaData['presunto_responsable'] ?? null;

                Log::info('Intentando guardar PresuntoResponsable desde API (DNI/RUC conocido)', [
                    'denuncia_id' => $denunciaId,
                    'api_data_from_session' => $apiDataFromSession
                ]);

                // Check if the data is nested under 'datos_encontrados' (from previous frontend logic)
                // If it is, use the nested object. Otherwise, use the data directly.
                $apiData = $apiDataFromSession['datos_encontrados'] ?? $apiDataFromSession;
                $tipoPersona = $denunciadoDecision['tipo_persona'] ?? null;

                if (!empty($apiData) && $tipoPersona) {
                    if ($tipoPersona === 'natural') {
                        if (isset($apiData['dni']) && !empty($apiData['dni'])) {
                            $datosResponsable = [
                                'denuncia_id' => $denunciaId,
                                'tipo' => 'natural',
                                'nombres' => $apiData['nombres'] ?? null,
                                'apellido_paterno' => $apiData['apellido_paterno'] ?? null,
                                'apellido_materno' => $apiData['apellido_materno'] ?? null,
                                'dni' => $apiData['dni'] ?? null,
                                'direccion' => $apiData['direccion'] ?? null,
                                'distrito' => $apiData['distrito'] ?? null,
                                'provincia' => $apiData['provincia'] ?? null,
                                'departamento' => $apiData['departamento'] ?? null,
                                'ubigeo' => $apiData['ubigeo'] ?? null,
                                'api_source' => $apiData['api_source'] ?? null,
                                'datos_api' => $apiData, // Store the full API data
                                'datos_encontrados_api' => true
                            ];
                            Log::info('Datos de persona natural (API) preparados para guardar.', $datosResponsable);
                        } else {
                            Log::warning('Datos de DNI de API están vacíos o incompletos. No se guardará PresuntoResponsable.', ['api_data' => $apiData]);
                        }
                    } elseif ($tipoPersona === 'juridica') {
                        if (isset($apiData['ruc']) && !empty($apiData['ruc'])) {
                            $datosResponsable = [
                                'denuncia_id' => $denunciaId,
                                'tipo' => 'juridica',
                                'razon_social' => $apiData['razon_social'] ?? null,
                                'ruc' => $apiData['ruc'] ?? null,
                                'representante_legal' => $apiData['representante_legal'] ?? null,
                                'cargo_representante' => $apiData['cargo_representante'] ?? null,
                                'estado' => $apiData['estado'] ?? null,
                                'actividad_economica' => $apiData['actividad_economica'] ?? null,
                                'direccion' => $apiData['direccion'] ?? null,
                                'distrito' => $apiData['distrito'] ?? null,
                                'provincia' => $apiData['provincia'] ?? null,
                                'departamento' => $apiData['departamento'] ?? null,
                                'ubigeo' => $apiData['ubigeo'] ?? null,
                                'api_source' => $apiData['api_source'] ?? null,
                                'datos_api' => $apiData, // Store the full API data
                                'datos_encontrados_api' => true
                            ];
                            Log::info('Datos de persona jurídica (API) preparados para guardar.', $datosResponsable);
                        } else {
                            Log::warning('Datos de RUC de API están vacíos o incompletos. No se guardará PresuntoResponsable.', ['api_data' => $apiData]);
                        }
                    }
                } else {
                    Log::warning('Datos de API para presunto responsable (DNI/RUC conocido) están vacíos o tipo_persona no definido. No se guardará PresuntoResponsable.', [
                        'denuncia_id' => $denunciaId,
                        'denunciado_decision' => $denunciadoDecision,
                        'api_data_empty' => empty($apiData),
                        'tipo_persona' => $tipoPersona
                    ]);
                }
            }
            // Sub-caso: DNI/RUC NO es conocido (datos de descripción manual)
            elseif (isset($denunciadoDecision['conoce_dni_ruc']) && $denunciadoDecision['conoce_dni_ruc'] === 'no') {
                $descripcionData = $denunciaData['describa_denunciado'] ?? null;
                Log::info('Intentando guardar PresuntoResponsable desde descripción manual (DNI/RUC desconocido)', [
                    'denuncia_id' => $denunciaId,
                    'descripcion_data_received' => $descripcionData
                ]);
                if (!empty($descripcionData) && isset($descripcionData['nombres']) && !empty($descripcionData['nombres'])) {
                    $datosResponsable = [
                        'denuncia_id' => $denunciaId,
                        'tipo' => $denunciadoDecision['tipo_persona'] ?? 'natural', // Usar el tipo de persona de la sección 'denunciado'
                        'nombres' => $descripcionData['nombres'] ?? null,
                        'detalle' => $descripcionData['detalle'] ?? null,
                        'datos_encontrados_api' => false
                    ];
                    Log::info('Datos de descripción manual preparados para guardar.', $datosResponsable);
                } else {
                    Log::warning('Datos de descripción manual para presunto responsable (DNI/RUC desconocido) están vacíos o incompletos. No se guardará PresuntoResponsable.', [
                        'denuncia_id' => $denunciaId,
                        'denunciado_decision' => $denunciadoDecision,
                        'descripcion_data' => $descripcionData
                    ]);
                }
            }
        }

        // Si después de toda la lógica, no se pudieron construir datos válidos, no se crea el registro.
        if (empty($datosResponsable)) {
            Log::warning('No se pudieron construir datos válidos para PresuntoResponsable. No se creará el registro.', [
                'denuncia_id' => $denunciaId,
                'denuncia_data' => $denunciaData
            ]);
            return;
        }

        try {
            PresuntoResponsable::create($datosResponsable);
            Log::info('👤 Presunto Responsable guardado correctamente', ['denuncia_id' => $denunciaId]);
        } catch (\Exception $e) {
            Log::error('Error al guardar el presunto responsable: ' . $e->getMessage(), [
                'denuncia_id' => $denunciaId,
                'datos_responsable' => $datosResponsable,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e; // Relanzar la excepción para que la transacción pueda hacer rollback
        }
    }
    /**
     * Guardar archivos de medios probatorios
     */
    private function guardarArchivosMediosProbatorios($denunciaId, $tipoDenuncia, $codigoDenuncia) // Añadir $codigoDenuncia
    {
        $sessionKey = 'archivos_medios_probatorios_' . $tipoDenuncia;
        $archivos = Session::get($sessionKey, []);

        foreach ($archivos as $archivoData) {
            // Crear directorio si no existe, usando el código y ID de la denuncia
            // Ejemplo de ruta: storage/app/public/denuncias/0001-2025-SIRDAH-123/medios-probatorios
            $directorioArchivos = 'denuncias/' . $codigoDenuncia . '-' . $denunciaId . '/medios-probatorios';
            Storage::makeDirectory($directorioArchivos);

            // Generar nombre único para el archivo dentro de la carpeta final
            // Se añade un uniqid() para evitar conflictos si se suben dos archivos con el mismo nombre original
            $nombreArchivoFinal = uniqid() . '_' . $archivoData['archivo_original'];
            $rutaArchivo = $directorioArchivos . '/' . $nombreArchivoFinal;

            // Mover archivo de la ubicación temporal a la permanente
            if (isset($archivoData['ruta_temporal']) && Storage::exists($archivoData['ruta_temporal'])) {
                Storage::move($archivoData['ruta_temporal'], $rutaArchivo);
                Log::info('Archivo movido de temporal a permanente', [
                    'origen' => $archivoData['ruta_temporal'],
                    'destino' => $rutaArchivo
                ]);
            } else {
                Log::warning('Archivo temporal no encontrado para mover', [
                    'id_sesion' => $archivoData['id'],
                    'ruta_esperada' => $archivoData['ruta_temporal'] ?? 'N/A'
                ]);
                continue; // Saltar al siguiente archivo si el actual no se encuentra
            }

            // Guardar registro en base de datos
            ArchivoDenuncia::create([
                'denuncia_id' => $denunciaId,
                'tipo_archivo' => $archivoData['tipo'],
                'nombre_documento' => $archivoData['nombre'],
                'archivo_original' => $archivoData['archivo_original'],
                'extension' => $archivoData['extension'],
                'mime_type' => $archivoData['mime_type'],
                'size' => $archivoData['size'],
                'size_formatted' => $archivoData['size_formatted'],
                'ruta_archivo' => $rutaArchivo, // Esta es la nueva ruta permanente
            ]);
        }

        Log::info('📎 Archivos guardados', [
            'denuncia_id' => $denunciaId,
            'count' => count($archivos)
        ]);
    }

    /**
     * Obtener todos los datos de denuncia desde sesión
     */
    private function obtenerTodosLosDatosDenuncia($tipoDenuncia)
    {
        $denunciaData = [];
        $secciones = ['problema_ambiental', 'denunciado', 'describa_denunciado', 'presunto_responsable', 'medios_probatorios'];

        foreach ($secciones as $seccion) {
            $sessionKey = 'denuncia_' . $tipoDenuncia . '.' . $seccion;
            $datos = Session::get($sessionKey, []);
            if (!empty($datos)) {
                $denunciaData[$seccion] = $datos;
            }
        }

        return $denunciaData;
    }

    /**
     * Limpiar sesiones específicas de un tipo de denuncia
     */
    private function limpiarSesionesDenuncia($tipoDenuncia)
    {
        $sessionKeys = [
            'ubicaciones_' . $tipoDenuncia,
            'archivos_medios_probatorios_' . $tipoDenuncia,
            'denuncia_' . $tipoDenuncia . '.problema_ambiental',
            'denuncia_' . $tipoDenuncia . '.denunciado',
            'denuncia_' . $tipoDenuncia . '.describa_denunciado',
            'denuncia_' . $tipoDenuncia . '.presunto_responsable',
            'denuncia_' . $tipoDenuncia . '.medios_probatorios'
        ];

        if ($tipoDenuncia === 'sin_reserva') {
            $sessionKeys[] = 'denunciantes_sin_reserva';
        }

        Session::forget($sessionKeys);

        Log::info('🧹 Sesiones limpiadas para tipo: ' . $tipoDenuncia);
    }
    /**
     * Procesar información del denunciado
     */
    private function procesarInfoDenunciado($denuncia)
    {
        if ($denuncia->identifico_causante === 'no') {
            return 'No se identificó al causante';
        }

        if ($denuncia->presuntoResponsable) {
            // Construir nombre completo
            if ($denuncia->presuntoResponsable->tipo === 'natural') {
                $partes = array_filter([
                    $denuncia->presuntoResponsable->nombres,
                    $denuncia->presuntoResponsable->apellido_paterno,
                    $denuncia->presuntoResponsable->apellido_materno
                ]);
                return implode(' ', $partes);
            } else {
                return $denuncia->presuntoResponsable->razon_social ?? 'Persona jurídica identificada';
            }
        }

        return 'Se identificó al causante';
    }

    /**
     * procesar información de medios probatorios
     */
    private function procesarInfoMediosProbatorios($denuncia)
    {
        if ($denuncia->cuenta_medios_probatorios === 'no') {
            return 'No se subieron medios probatorios';
        }

        $totalArchivos = $denuncia->archivos->count();
        if ($totalArchivos > 0) {
            return "Tiene medios probatorios ({$totalArchivos} archivo(s))";
        }

        return 'Tiene medios probatorios';
    }

    public function confirmacionFinal($codigo)
    {
        return view('sirdah.confirmacion', compact('codigo'));
    }

    public function confirmacionSinReserva($codigo)
    {
        return view('sirdah.denuncia-anonima.confirmacion-final', compact('codigo'));
    }

    /**
     * Determinar el siguiente paso en el flujo de denuncia
     * ACTUALIZADO: Lógica condicional basada en las respuestas del usuario
     */
    private function determinarSiguientePaso($tipoDenuncia, $seccionActual, $datos = [])
    {
        // Lógica especial para la sección "denunciado"
        if ($seccionActual === 'denunciado') {
            // Si NO identificó al causante, ir directo a medios probatorios
            if (isset($datos['identifico_causante']) && $datos['identifico_causante'] === 'no') {
                return $tipoDenuncia === 'anonima' ?
                    route('denuncia_anonima.medios_probatorios') :
                    route('denuncia_sin_reserva.medios_probatorios');
            }

            // Si SÍ identificó al causante y conoce DNI/RUC, ir a presunto responsable
            if (
                isset($datos['identifico_causante']) && $datos['identifico_causante'] === 'si' &&
                isset($datos['conoce_dni_ruc']) && $datos['conoce_dni_ruc'] === 'si' &&
                isset($datos['tipo_persona'])
            ) {
                return $tipoDenuncia === 'anonima' ?
                    route('denuncia_anonima.presunto_responsable') :
                    route('denuncia_sin_reserva.presunto_responsable');
            }

            // Si SÍ identificó pero NO conoce DNI/RUC, ir a describa denunciado
            if (
                isset($datos['identifico_causante']) && $datos['identifico_causante'] === 'si' &&
                isset($datos['conoce_dni_ruc']) && $datos['conoce_dni_ruc'] === 'no'
            ) {
                return $tipoDenuncia === 'anonima' ?
                    route('denuncia_anonima.describa_denunciado') :
                    route('denuncia_sin_reserva.describa_denunciado');
            }
        }

        // Flujo normal para otras secciones - ACTUALIZADO
        $flujos = [
            'anonima' => [
                'problema_ambiental' => route('denuncia_anonima.denunciado'),
                'describa_denunciado' => route('denuncia_anonima.medios_probatorios'), // CAMBIADO: va directo a medios probatorios
                'presunto_responsable' => route('denuncia_anonima.medios_probatorios'),
                'medios_probatorios' => route('denuncia_anonima.vista_previa')
            ],
            'sin_reserva' => [
                'problema_ambiental' => route('denuncia_sin_reserva.denunciado'),
                'describa_denunciado' => route('denuncia_sin_reserva.medios_probatorios'), // CAMBIADO: va directo a medios probatorios
                'presunto_responsable' => route('denuncia_sin_reserva.medios_probatorios'),
                'medios_probatorios' => route('denuncia_sin_reserva.vista_previa')
            ]
        ];

        return $flujos[$tipoDenuncia][$seccionActual] ?? route('home');
    }


    private function generarCodigoDenuncia()
    {
        $currentYear = date('Y');
        $prefix = 'SIRDAH'; // El sufijo fijo para el código

        // Usar una transacción con un bloqueo para asegurar la generación atómica del código
        DB::beginTransaction();
        try {
            // Encontrar el último código para el año actual, bloqueando la tabla para actualización
            $lastDenuncia = Denuncia::where('codigo_denuncia', 'like', "%-{$currentYear}-{$prefix}")
                ->orderBy('id', 'desc') // Ordenar por ID para obtener la entrada más reciente
                ->lockForUpdate() // Bloquear la fila para actualización
                ->first();

            $nextNumber = 1;
            if ($lastDenuncia) {
                // Extraer la parte numérica del último código (ej. "0001" de "0001-2025-SIRDAH")
                $parts = explode('-', $lastDenuncia->codigo_denuncia);
                if (count($parts) === 3 && is_numeric($parts[0])) {
                    $lastNumber = (int)$parts[0];
                    $nextNumber = $lastNumber + 1;
                }
            }

            $newCode = sprintf('%04d', $nextNumber) . '-' . $currentYear . '-' . $prefix;


            DB::commit(); // Confirmar la transacción
            Log::info('Código de denuncia generado', ['code' => $newCode]);
            return $newCode;
        } catch (\Exception $e) {
            DB::rollBack(); // Revertir en caso de error
            Log::error('Error al generar el código de denuncia: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            throw $e; // Relanzar la excepción para que sea manejada en un nivel superior
        }
    }
}
