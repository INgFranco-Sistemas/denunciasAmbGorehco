<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ArchivoDenuncia extends Model
{
    use HasFactory;

    protected $table = 'archivos_denuncia';

    protected $fillable = [
        'denuncia_id',
        'tipo_archivo',
        'nombre_documento',
        'archivo_original',
        'extension',
        'mime_type',
        'size',
        'size_formatted',
        'ruta_archivo',
        'contenido_base64'
    ];

    protected $casts = [
        'size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relación con denuncia
    public function denuncia()
    {
        return $this->belongsTo(Denuncia::class);
    }

    // Obtener URL del archivo
    public function getUrlAttribute()
    {
        return Storage::url($this->ruta_archivo);
    }

    // Obtener ruta completa del archivo
    public function getRutaCompletaAttribute()
    {
        return Storage::path($this->ruta_archivo);
    }

    // Verificar si el archivo existe
    public function existeArchivo()
    {
        return Storage::exists($this->ruta_archivo);
    }

    // Eliminar archivo del storage
    public function eliminarArchivo()
    {
        if ($this->existeArchivo()) {
            return Storage::delete($this->ruta_archivo);
        }
        return true;
    }
}