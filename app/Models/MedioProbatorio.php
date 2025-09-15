<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MedioProbatorio extends Model
{
    use HasFactory;

    protected $table = 'medios_probatorios';

    protected $fillable = [
        'denuncia_id',
        'tipo_archivo',
        'nombre_documento',
        'nombre_archivo_original',
        'nombre_archivo_storage',
        'ruta_storage',
        'extension',
        'tamaño_bytes',
        'tamaño_formateado',
        'mime_type'
    ];

    protected $casts = [
        'tamaño_bytes' => 'integer',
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
        return Storage::url($this->ruta_storage);
    }

    // Obtener ruta completa del archivo
    public function getRutaCompletaAttribute()
    {
        return Storage::path($this->ruta_storage);
    }

    // Verificar si el archivo existe
    public function existeArchivo()
    {
        return Storage::exists($this->ruta_storage);
    }

    // Eliminar archivo del storage
    public function eliminarArchivo()
    {
        if ($this->existeArchivo()) {
            return Storage::delete($this->ruta_storage);
        }
        return true;
    }
}