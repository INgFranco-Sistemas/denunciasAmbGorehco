<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Denuncia;
use ZipArchive;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;

class AdminController extends Controller
{

    /**
     * Verificar si el usuario está autenticado como admin
     */
    private function isAuthenticated()
    {
        return Session::has('admin_authenticated') && Session::get('admin_authenticated') === true;
    }

    /**
     * Middleware personalizado para verificar autenticación
     */
    private function requireAuth()
    {
        if (!$this->isAuthenticated()) {
            return redirect()->route('admin.login')->with('error', 'Debe iniciar sesión para acceder');
        }
        return null;
    }

    /**
     * Mostrar formulario de login administrativo
     */
    public function showLogin()
    {
        if ($this->isAuthenticated()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }

    /**
     * Procesar login administrativo
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'El email es obligatorio',
            'email.email' => 'Ingrese un email válido',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'Las credenciales proporcionadas no coinciden con nuestros registros'
        ]);

        $email = $request->email;
        $password = $request->password;

        $user = User::where('email', $email)->first();

        // Verificar si el usuario existe y la contraseña es correcta
        if ($user && Hash::check($password, $user->password)) {
            // Establecer sesión de administrador
            Session::put('admin_authenticated', true);
            Session::put('admin_email', $email);
            Session::put('admin_user_id', $user->id);
            Session::put('admin_user_name', $user->name);
            Session::put('admin_login_time', now());
            
            Log::info('Login administrativo exitoso', [
                'user_id' => $user->id,
                'email' => $email,
                'name' => $user->name,
                'ip' => $request->ip()
            ]);

            return redirect()->route('admin.dashboard')
                ->with('success', '¡Bienvenido al panel administrativo, ' . $user->name . '!');
        }

        Log::warning('Intento de login fallido', [
            'email' => $request->email,
            'user_exists' => $user ? 'sí' : 'no',
            'ip' => $request->ip()
        ]);

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Dashboard administrativo
     */
    public function dashboard()
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        try {
            // Estadísticas generales
            $totalDenuncias = Denuncia::count();
            $denunciasAnonimas = Denuncia::where('tipo_denuncia', 'anonima')->count();
            $denunciasSinReserva = Denuncia::where('tipo_denuncia', 'sin_reserva')->count();
            $denunciasRecientes = Denuncia::where('created_at', '>=', now()->subDays(7))->count();

            // Denuncias por estado
            $estadisticasEstado = Denuncia::selectRaw('
                COALESCE(estado, "registrada") as estado, 
                COUNT(*) as total
            ')
            ->groupBy('estado')
            ->get()
            ->pluck('total', 'estado')
            ->toArray();

            // Denuncias recientes para mostrar en el dashboard
            $denunciasRecientesDetalle = Denuncia::with(['denunciantes', 'ubicaciones'])
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get();

            return view('admin.dashboard', compact(
                'totalDenuncias',
                'denunciasAnonimas', 
                'denunciasSinReserva',
                'denunciasRecientes',
                'estadisticasEstado',
                'denunciasRecientesDetalle'
            ));

        } catch (\Exception $e) {
            Log::error('Error en dashboard administrativo: ' . $e->getMessage());
            return view('admin.dashboard')->with('error', 'Error al cargar el dashboard');
        }
    }

    /**
     * Listar todas las denuncias
     */
    public function denuncias(Request $request)
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        try {
            $query = Denuncia::with(['denunciantes', 'ubicaciones']);

            // Filtros
            if ($request->filled('tipo')) {
                $query->where('tipo_denuncia', $request->tipo);
            }

            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->filled('fecha_desde')) {
                $query->whereDate('created_at', '>=', $request->fecha_desde);
            }

            if ($request->filled('fecha_hasta')) {
                $query->whereDate('created_at', '<=', $request->fecha_hasta);
            }

            if ($request->filled('buscar')) {
                $buscar = $request->buscar;
                $query->where(function($q) use ($buscar) {
                    $q->where('codigo_denuncia', 'like', "%{$buscar}%")
                      ->orWhere('descripcion_problema', 'like', "%{$buscar}%")
                      ->orWhereHas('denunciantes', function($subQ) use ($buscar) {
                          $subQ->where('nombres', 'like', "%{$buscar}%")
                               ->orWhere('apellido_paterno', 'like', "%{$buscar}%")
                               ->orWhere('razon_social', 'like', "%{$buscar}%");
                      });
                });
            }

            $denuncias = $query->orderBy('created_at', 'desc')->paginate(15);

            return view('admin.denuncias.index', compact('denuncias'));

        } catch (\Exception $e) {
            Log::error('Error listando denuncias: ' . $e->getMessage());
            return back()->with('error', 'Error al cargar las denuncias');
        }
    }

 /**
     * Método mejorado para descargar PDF con Snappy
     */
    public function descargarPdf($id)
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        try {
            $denuncia = Denuncia::with([
                'denunciantes', 
                'ubicaciones', 
                'presuntoResponsable', 
                'archivos'
            ])->findOrFail($id);

            $estadoAnterior = $denuncia->estado;
            $denuncia->update([
                'estado' => 'recibida',
                'observaciones_admin' => ($denuncia->observaciones_admin ?? '') . "\n\n[SISTEMA " . now()->format('d/m/Y H:i') . "]: PDF descargado por administrador. Estado cambiado automáticamente a 'Recibida'.",
                'updated_at' => now()
            ]);

            Log::info('Iniciando generación de PDF con Snappy para denuncia:', ['codigo' => $denuncia->codigo_denuncia]);

            $datosCompletos = $denuncia->datos_completos;
            if (is_string($datosCompletos)) {
                $datosCompletos = json_decode($datosCompletos, true) ?? [];
            } elseif (!is_array($datosCompletos)) {
                $datosCompletos = [];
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

            $problemaDenuncia = $datosCompletos['problema_ambiental']['descripcion_problema'] ?? $denuncia->descripcion_problema ?? 'No especificado';
            $mediosProbatoriosInfo = $datosCompletos['medios_probatorios']['info'] ?? 'No especificado';
            $logoBase64 = $this->getImageAsBase64('images/logo2.png');

            if ($denuncia->tipo_denuncia === 'anonima') {
                $pdf = PDF::loadView('admin.pdf.denuncia-anonima', [
                    'codigoDenuncia' => $denuncia->codigo_denuncia,
                    'problemaDenuncia' => $problemaDenuncia,
                    'mediosProbatoriosInfo' => $mediosProbatoriosInfo,
                    'ubicaciones' => $ubicacionesArray,
                    'denuncia' => $denuncia,
                    'logoBase64' => $logoBase64,
                ]);
            } else {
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

                $pdf = PDF::loadView('admin.pdf.denuncia-sin-reserva', [
                    'codigoDenuncia' => $denuncia->codigo_denuncia,
                    'problemaDenuncia' => $problemaDenuncia,
                    'mediosProbatoriosInfo' => $mediosProbatoriosInfo,
                    'ubicaciones' => $ubicacionesArray,
                    'denunciantes' => $denunciantesArray,
                    'denuncia' => $denuncia,
                    'logoBase64' => $logoBase64,
                ]);
            }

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
                'lowquality' => false,
                'grayscale' => false,
            ]);

            $filename = 'denuncia_' . $denuncia->codigo_denuncia . '_' . date('Y-m-d') . '.pdf';
            
            Log::info('PDF con Snappy generado exitosamente', [
                'filename' => $filename,
                'denuncia_id' => $id,
                'tipo' => $denuncia->tipo_denuncia,
                'estado_anterior' => $estadoAnterior,
                'admin_email' => Session::get('admin_email')
            ]);

            return $pdf->download($filename);

        } catch (\Exception $e) {
            Log::error('Error al generar PDF con Snappy: ' . $e->getMessage(), [
                'codigo' => $denuncia->codigo_denuncia ?? 'N/A',
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Error al generar el PDF: ' . $e->getMessage());
        }
    }

    /**
     * Método auxiliar para convertir imagen a base64
     */
    private function getImageAsBase64($path)
    {
        try {
            $fullPath = public_path($path);
            if (file_exists($fullPath)) {
                $imageData = file_get_contents($fullPath);
                $mimeType = mime_content_type($fullPath);
                return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
            }
            return '';
        } catch (\Exception $e) {
            Log::warning('No se pudo cargar la imagen: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Descargar medios probatorios de una denuncia como ZIP
     */
    public function descargarMedios($id)
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        try {
            $denuncia = Denuncia::with('archivos')->findOrFail($id);

            if (!$denuncia->archivos || $denuncia->archivos->count() === 0) {
                return back()->with('error', 'Esta denuncia no tiene medios probatorios');
            }

            Log::info('Iniciando descarga de medios probatorios', [
                'denuncia_id' => $id,
                'codigo' => $denuncia->codigo_denuncia,
                'total_archivos' => $denuncia->archivos->count()
            ]);

            $zipFileName = 'medios_probatorios_' . $denuncia->codigo_denuncia . '_' . date('Y-m-d') . '.zip';
            $tempDir = storage_path('app/temp');
            $zipPath = $tempDir . '/' . $zipFileName;
            
            if (!file_exists($tempDir)) {
                mkdir($tempDir, 0755, true);
            }

            if (file_exists($zipPath)) {
                unlink($zipPath);
            }

            $zip = new ZipArchive();
            $result = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
            
            if ($result !== TRUE) {
                throw new \Exception('No se pudo crear el archivo ZIP. Código de error: ' . $result);
            }

            $archivosAgregados = 0;
            foreach ($denuncia->archivos as $archivo) {
                $rutasPosibles = [
                    storage_path('app/' . $archivo->ruta_archivo),
                    storage_path('app/private/' . $archivo->ruta_archivo),
                    storage_path('app/denuncias/' . $denuncia->codigo_denuncia . '-' . $denuncia->id . '/medios-probatorios/' . $archivo->archivo_original),
                    storage_path('app/private/denuncias/' . $denuncia->codigo_denuncia . '-' . $denuncia->id . '/medios-probatorios/' . $archivo->archivo_original),
                ];

                $rutaArchivo = null;
                foreach ($rutasPosibles as $rutaPosible) {
                    if (file_exists($rutaPosible)) {
                        $rutaArchivo = $rutaPosible;
                        break;
                    }
                }

                Log::info('Procesando archivo para ZIP', [
                    'archivo_id' => $archivo->id,
                    'nombre_documento' => $archivo->nombre_documento,
                    'archivo_original' => $archivo->archivo_original,
                    'ruta_bd' => $archivo->ruta_archivo,
                    'ruta_encontrada' => $rutaArchivo,
                    'rutas_intentadas' => $rutasPosibles
                ]);
                
                if ($rutaArchivo && file_exists($rutaArchivo)) {
                    $nombreEnZip = $archivo->nombre_documento . '_' . $archivo->archivo_original;
                    $zip->addFile($rutaArchivo, $nombreEnZip);
                    $archivosAgregados++;
                    
                    Log::info('Archivo agregado al ZIP exitosamente', [
                        'archivo_id' => $archivo->id,
                        'nombre_zip' => $nombreEnZip,
                        'ruta_usada' => $rutaArchivo
                    ]);
                } else {
                    Log::warning('Archivo no encontrado en ninguna ruta', [
                        'archivo_id' => $archivo->id,
                        'rutas_intentadas' => $rutasPosibles
                    ]);
                }
            }

            if ($archivosAgregados === 0) {
                $zip->close();
                if (file_exists($zipPath)) {
                    unlink($zipPath);
                }
                
                Log::error('No se encontraron archivos físicos', [
                    'denuncia_id' => $id,
                    'codigo' => $denuncia->codigo_denuncia,
                    'archivos_bd' => $denuncia->archivos->count(),
                    'storage_path' => storage_path('app'),
                    'directorio_denuncias' => storage_path('app/denuncias'),
                    'directorio_private' => storage_path('app/private/denuncias')
                ]);
                
                return back()->with('error', 'No se encontraron archivos físicos para descargar. Verifique que los archivos existan en el storage.');
            }

            $infoContent = "MEDIOS PROBATORIOS - DENUNCIA: " . $denuncia->codigo_denuncia . "\n";
            $infoContent .= "Tipo de denuncia: " . ($denuncia->tipo_denuncia === 'anonima' ? 'Anónima' : 'Sin reserva de identidad') . "\n";
            $infoContent .= "Fecha de denuncia: " . $denuncia->created_at->format('d/m/Y H:i') . "\n";
            $infoContent .= "Fecha de descarga: " . date('d/m/Y H:i') . "\n";
            $infoContent .= "Descargado por: " . Session::get('admin_email') . "\n\n";
            $infoContent .= "ARCHIVOS INCLUIDOS:\n";
            
            foreach ($denuncia->archivos as $archivo) {
                $infoContent .= "- " . $archivo->nombre_documento . " (" . $archivo->archivo_original . ")\n";
                $infoContent .= "  Tipo: " . ucfirst($archivo->tipo_archivo) . "\n";
                $infoContent .= "  Tamaño: " . ($archivo->size_formatted ?? 'No especificado') . "\n";
                $infoContent .= "  Fecha de carga: " . $archivo->created_at->format('d/m/Y H:i') . "\n\n";
            }

            $zip->addFromString('INFORMACION_DESCARGA.txt', $infoContent);
            
            if (!$zip->close()) {
                throw new \Exception('Error al finalizar la creación del archivo ZIP');
            }

            if (!file_exists($zipPath)) {
                throw new \Exception('El archivo ZIP no se creó correctamente');
            }

            Log::info('Medios probatorios descargados exitosamente', [
                'denuncia_id' => $id,
                'codigo' => $denuncia->codigo_denuncia,
                'archivos_incluidos' => $archivosAgregados,
                'zip_path' => $zipPath,
                'zip_size' => filesize($zipPath),
                'admin_email' => Session::get('admin_email')
            ]);

            return response()->download($zipPath, $zipFileName, [
                'Content-Type' => 'application/zip',
            ])->deleteFileAfterSend(false);

        } catch (\Exception $e) {
            Log::error('Error descargando medios probatorios: ' . $e->getMessage(), [
                'denuncia_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            
            if (isset($zipPath) && file_exists($zipPath)) {
                unlink($zipPath);
            }
            
            return back()->with('error', 'Error al descargar los medios probatorios: ' . $e->getMessage());
        }
    }

    public function limpiarArchivosTemporales()
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        try {
            $tempDir = storage_path('app/temp');
            if (!file_exists($tempDir)) {
                return back()->with('info', 'No hay directorio temporal para limpiar');
            }

            $archivos = glob($tempDir . '/*.zip');
            $eliminados = 0;
            
            foreach ($archivos as $archivo) {
                if (filemtime($archivo) < (time() - 3600)) {
                    unlink($archivo);
                    $eliminados++;
                }
            }

            Log::info('Limpieza de archivos temporales completada', [
                'archivos_eliminados' => $eliminados,
                'admin_email' => Session::get('admin_email')
            ]);

            return back()->with('success', "Se eliminaron {$eliminados} archivos temporales");

        } catch (\Exception $e) {
            Log::error('Error limpiando archivos temporales: ' . $e->getMessage());
            return back()->with('error', 'Error al limpiar archivos temporales');
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        Session::forget('admin_authenticated');
        Session::forget('admin_email');
        Session::forget('admin_login_time');
        Session::flush();

        return redirect()->route('home')->with('success', 'Sesión cerrada correctamente');
    }
}
