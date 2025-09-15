<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Denuncia Ambiental Sin Reserva - {{ $codigoDenuncia ?? 'Nueva Denuncia' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 10px;
            color: #2c3e50;
            font-size: 14px;
            line-height: 1.4;
            background: #fff;
        }
        .document-container {
            max-width: 100%;
            margin: 0;
            background: white;
            min-height: 80vh;
        }
        
        /* Header*/
        .header-oficial {
            border-radius: 5px;
            padding: 8px;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .logo-cell {
            width: 50px;
            vertical-align: middle;
        }
        
        .titulo-cell {
            text-align: center;
            vertical-align: middle;
            padding: 0 20px;
        }
        
        .codigo-cell {
            width: 180px;
            text-align: center;
            vertical-align: middle;
        }
        
        .titulo-principal {
            font-size: 18px;
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .subtitulo {
            font-size: 14px;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .entidad {
            font-size: 12px;
            color: #7f8c8d;
            font-style: italic;
        }
        
        .codigo-label {
            font-size: 12px;
            color: #7f8c8d;
            margin-bottom: 5px;
        }
        
        .codigo-value {
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
            letter-spacing: 1px;
            border: 2px solid #27ae60;
            padding: 4px;
            border-radius: 5px;
            background: #fff;
        }
        
        /* Características */
        .caracteristicas-oficiales { 
            color: rgb(0, 0, 0);
            padding: 6px 15px;
            margin-bottom: 12px;
            border-radius: 8px;
        }
        
        .caracteristicas-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .caracteristicas-table td {
            padding: 2px 15px;
            font-size: 15px;
            font-weight: 500;
        }
        
        .caracteristica-label {
            font-weight: black;
        }
        
        /* Secciones */
        .seccion-header {
            background: #b6aeae;
            color: #151515;
            padding: 8px 15px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .seccion-content {
            padding: 10px;
            background: #fff;
        }
        
        .campo-oficial {
            margin-bottom: 8px;
            padding: 6px;
            border-left: 4px solid #27ae60;
            background: #f8f9fa;
            border-radius: 0 5px 5px 0;
        }
        
        .campo-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 3px;
            font-size: 13px;
        }
        
        .campo-value {
            color: #34495e;
            font-size: 14px;
            line-height: 1.5;
        }
     
        .no-definido {
            color: #95a5a6;
            font-style: italic;
        }
        
        /* Estilos para denunciantes */
        .denunciante-item {
            border: 2px solid #b6aeae;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background: #fdf2f2;
        }
        
        .denunciante-header {
            background: #e6dede;
            color: white;
            padding: 8px 15px;
            margin: -15px -15px 15px -15px;
            border-radius: 6px 6px 0 0;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .denunciante-representante {
            background: #918d8d;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 11px;
        }
        
        .denunciante-datos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        
        .denunciante-datos > div {
            background: white;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #807a7a;
            font-size: 13px;
        }
        
        /* Ubicaciones */
        .ubicaciones-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }
        
        .ubicacion-direccion {
            background: #fff;
            padding: 12px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
            margin-bottom: 10px;
        }
        
        .ubicacion-detalles {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin: 10px 0;
        }
        
        .ubicacion-detalles > div {
            background: white;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #bdc3c7;
            font-size: 12px;
        }
        
        .coordenadas-oficiales {
            background: #afb3b5;
            color: white;
            padding: 12px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            margin-top: 10px;
        }
        
        /* Archivos */
        .archivos-oficiales {
            background: #e8f5e8;
            border: 2px solid #27ae60;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .archivos-titulo {
            color: #27ae60;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 15px;
        }
        
        .archivo-item {
            background: white;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            border-left: 4px solid #27ae60;
            font-size: 13px;
        }
        
        /* Footer */
        .footer-oficial {
            margin-top: 20px;
            padding: 15px;
            background: #b6aeae;
            color: rgb(0, 0, 0);
            text-align: center;
            border-radius: 8px;
        }
        
        .footer-oficial .titulo {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .footer-oficial .subtitulo {
            font-size: 14px;
            margin-bottom: 5px;
            color: #1d1b1b;
        }
        
        .footer-oficial .fecha {
            font-size: 12px;
            color: #f3f0f0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .ubicaciones-grid {
                grid-template-columns: 1fr;
            }
            .ubicacion-detalles {
                grid-template-columns: 1fr;
            }
            .denunciante-datos {
                grid-template-columns: 1fr;
            }
        }
        
        /* Configuración de impresión adaptada */
        @media print {
            body { 
                padding: 8px;
                font-size: 12px;
            }
            .document-container {
                max-width: none;
                width: 100%;
            }
            .seccion-oficial {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            @page {
                margin: 0.8cm;
                size: A4;
            }
        }
    </style>
</head>
<body>
    <div class="document-container">
         <!-- Header  --> 
        <div class="header-oficial">
            <table class="header-table">
                <tr>
                    <td class="logo-cell">
                        <img src="{{ $logoBase64 }}" alt="Logo Gobierno Regional Huánuco" height="60">
                    </td>
                    <td class="titulo-cell">
                        <div class="subtitulo">Sistema Regional de Denuncias Ambientales de Huanuco</div>
                        <div class="entidad">SIRDAH</div>
                        <div class="fecha">Fecha de generación: {{ date('d/m/Y') }}</div>
                    </td>
                    <td class="codigo-cell">
                        <div class="codigo-label">Código de Trámite:</div>
                        <div class="codigo-value">{{ $codigoDenuncia ?? 'N/A' }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- Características -->
        <div class="caracteristicas-oficiales">
            <table class="caracteristicas-table">
                <tr>
                    <td class="caracteristica-label">Tipo de denuncia:</td>
                    <td>SIN RESERVA DE IDENTIDAD</td>
                    <td class="caracteristica-label">Medio de tramite:</td>
                    <td>VIRTUAL</td>
                </tr>
            </table>
        </div>
        
          <!-- Sección 1: Datos del denunciante con información completa -->
        <div class="seccion-oficial">
            <div class="seccion-header">1. DATOS DEL DENUNCIANTE</div>
            <div class="seccion-content">
                @if(isset($denunciantes) && is_array($denunciantes) && count($denunciantes) > 0)
                    @foreach($denunciantes as $index => $denunciante)
                        <div style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #424141;">
                            <div style="background: #a7a4a3; color: rgb(51, 48, 48); padding: 6px 12px; margin-bottom: 10px; border-radius: 5px; font-weight: bold; display: flex; justify-content: space-between; align-items: center;">
                                <span>Denunciante {{ $index + 1 }}</span>
                                @if($denunciante['es_representante'] ?? false)
                                    <span style="background: #c0bebd; padding: 2px 6px; border-radius: 8px; font-size: 10px;">REPRESENTANTE</span>
                                @endif
                            </div>
                            
                            @if($denunciante['tipo'] === 'natural')
                                <div class="campo-oficial">
                                    <div class="campo-label">Nombre completo:</div>
                                    <div class="campo-value">
                                        {{ $denunciante['nombres'] ?? 'No definido' }} 
                                        {{ $denunciante['apellido_paterno'] ?? '' }} 
                                        {{ $denunciante['apellido_materno'] ?? '' }}
                                    </div>
                                </div>
                                <div class="campo-oficial">
                                    <div class="campo-label">Documento de identidad:</div>
                                    <div class="campo-value">DNI: {{ $denunciante['dni'] ?? 'No definido' }}</div>
                                </div>
                            @else
                                <div class="campo-oficial">
                                    <div class="campo-label">Razón social:</div>
                                    <div class="campo-value">{{ $denunciante['razon_social'] ?? 'No definido' }}</div>
                                </div>
                                <div class="campo-oficial">
                                    <div class="campo-label">RUC:</div>
                                    <div class="campo-value">{{ $denunciante['ruc'] ?? 'No definido' }}</div>
                                </div>
                                @if($denunciante['representante_legal'] ?? false)
                                    <div class="campo-oficial">
                                        <div class="campo-label">Representante legal:</div>
                                        <div class="campo-value">{{ $denunciante['representante_legal'] }}</div>
                                    </div>
                                @endif
                            @endif
                            <div class="campo-oficial">
                                <div class="campo-label">Email:</div>
                                <div class="campo-value">{{ $denunciante['email'] ?? 'No definido' }}</div>
                            </div>
                            <div class="campo-oficial">
                                <div class="campo-label">Teléfono:</div>
                                <div class="campo-value">{{ $denunciante['telefono'] ?? 'No definido' }}</div>
                            </div>
                            <div class="campo-oficial">
                                <div class="campo-label">Ubicación:</div>
                                <div class="campo-value">
                                    {{ $denunciante['distrito'] ?? 'No definido' }}
                                    {{ $denunciante['provincia'] ?? '' }}
                                    {{ $denunciante['departamento'] ?? '' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="campo-oficial">
                        <div class="campo-value no-definido">No se registraron datos del denunciante</div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Sección 2: Datos del denunciado -->
        <div class="seccion-oficial">
            <div class="seccion-header">2. DATOS DEL DENUNCIADO</div>
            <div class="seccion-content">
                @if(($denuncia->presuntoResponsable ?? false))
                    @if($denuncia->presuntoResponsable->tipo === 'natural')
                        <div class="campo-oficial">
                            <div class="campo-label">Nombre completo:</div>
                            <div class="campo-value">
                                {{ $denuncia->presuntoResponsable->nombres ?? 'No definido' }} 
                                {{ $denuncia->presuntoResponsable->apellido_paterno  }} 
                                {{ $denuncia->presuntoResponsable->apellido_materno  }}
                            </div>
                        </div>
                        <div class="campo-oficial">
                            <div class="campo-label">Documento de identidad:</div>
                            <div class="campo-value">DNI: {{ $denuncia->presuntoResponsable->dni ?? 'No definido' }}</div>
                        </div>
                    @else
                        <div class="campo-oficial">
                            <div class="campo-label">Razón social:</div>
                            <div class="campo-value">{{ $denuncia->presuntoResponsable->razon_social ?? 'No definido' }}</div>
                        </div>
                        <div class="campo-oficial">
                            <div class="campo-label">RUC:</div>
                            <div class="campo-value">{{ $denuncia->presuntoResponsable->ruc ?? 'No definido' }}</div>
                        </div>
                        @if($denuncia->presuntoResponsable->representante_legal)
                            <div class="campo-oficial">
                                <div class="campo-label">Representante legal:</div>
                                <div class="campo-value">{{ $denuncia->presuntoResponsable->representante_legal }}</div>
                            </div>
                        @endif
                    @endif
                    <div class="campo-oficial">
                        <div class="campo-label">Ubicación:</div>
                        <div class="campo-value">
                            {{ $denuncia->presuntoResponsable->distrito ?? 'No definido' }} 
                            {{ $denuncia->presuntoResponsable->provincia  }}
                            {{ $denuncia->presuntoResponsable->departamento  }}
                        </div>
                    </div>
                @else
                    <div class="campo-oficial">
                        <div class="campo-label">Identificación del responsable:</div>
                        <div class="campo-value no-definido">No se identificó al presunto responsable</div>
                    </div>
                @endif
            </div>
        </div>
        
         <!-- Sección 3: Hechos denunciados -->
        <div class="seccion-oficial">
            <div class="seccion-header">3. DATOS DE LA DENUNCIA</div>
            <div class="seccion-content">
                <div class="campo-oficial">
                    <div class="campo-label">Descripción de los hechos:</div>
                    <div class="campo-value ">
                        @if($problemaDenuncia)
                            {{ $problemaDenuncia }}
                        @else
                            <span class="no-definido">No se proporcionó descripción</span>
                        @endif
                    </div>
                </div>
                
                <div class="campo-oficial">
                    <div class="campo-label">Ubicación de los hechos:</div>
                    @if(isset($ubicaciones) && is_array($ubicaciones) && count($ubicaciones) > 0)
                        <div class="ubicaciones-grid">
                            @foreach($ubicaciones as $index => $ubicacion)
                                <div>
                                    <div class="ubicacion-numero">Ubicación {{ $index + 1 }}</div>
                                    <div class="ubicacion-detalles">
                                        <div><strong>Dirección:</strong><br>
                                        @if(isset($ubicacion['direccion']) && $ubicacion['direccion'])
                                            {{ $ubicacion['direccion'] }}
                                        @else
                                            <span class="no-definido">No especificada</span>
                                        @endif
                                        </div>
                                        <div><strong>Distrito:</strong><br>{{ $ubicacion['distrito'] ?? 'No definido' }}</div>
                                        <div><strong>Provincia:</strong><br>{{ $ubicacion['provincia'] ?? 'No definido' }}</div>
                                        <div><strong>Departamento:</strong><br>{{ $ubicacion['departamento'] ?? 'No definido' }}</div>
                                    </div>
                                    
                                    <div class="coordenadas-oficiales">
                                        <strong>COORDENADAS GEOGRÁFICAS</strong><br>
                                        Latitud: {{ isset($ubicacion['latitud']) && $ubicacion['latitud'] ? number_format($ubicacion['latitud'], 6) : 'No definido' }}°<br>
                                        Longitud: {{ isset($ubicacion['longitud']) && $ubicacion['longitud'] ? number_format($ubicacion['longitud'], 6) : 'No definido' }}°
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="campo-value no-definido">No se registraron ubicaciones específicas</div>
                    @endif
                </div>
            </div>
        </div>
        
          <!-- Sección 4: Medios probatorios -->
        <div class="seccion-oficial">
            <div class="seccion-header">4. MEDIOS PROBATORIOS</div>
            <div class="seccion-content">
                <div class="campo-oficial">
                    <div class="campo-label">Estado de medios probatorios:</div>
                    <div class="campo-value">
                        @if($mediosProbatoriosInfo)
                            {{ $mediosProbatoriosInfo }}
                        @else
                            <span class="no-definido">No se especificó información sobre medios probatorios</span>
                        @endif
                    </div>
                </div>
                
                @if(($denuncia->archivos ?? collect())->count() > 0)
                    <div class="archivos-oficiales">
                        @foreach($denuncia->archivos as $archivo)
                            <div class="archivo-item">
                                <strong>{{ $archivo->nombre_documento ?? 'Documento sin nombre' }}</strong><br>
                                Archivo: {{ $archivo->archivo_original ?? 'No definido' }}<br>
                                Tipo: {{ $archivo->tipo_archivo ? ucfirst($archivo->tipo_archivo) : 'No definido' }}
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="campo-oficial">
                        <div class="campo-value no-definido">No se adjuntaron archivos como medios probatorios</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
