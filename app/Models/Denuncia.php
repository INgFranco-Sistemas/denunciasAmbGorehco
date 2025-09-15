<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Denuncia extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo_denuncia',
        'tipo_denuncia',
        'estado',
        'descripcion_problema',
        'identifico_causante',
        'conoce_dni_ruc',
        'tipo_persona',
        'cuenta_medios_probatorios',
        'total_archivos',
        'datos_completos'
    ];

    protected $casts = [
        'datos_completos' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relaciones
    public function denunciantes()
    {
        return $this->hasMany(Denunciante::class);
    }

    public function ubicaciones()
    {
        return $this->hasMany(Ubicacion::class);
    }

    // Singular para relación uno a uno
    public function presuntoResponsable()
    {
        return $this->hasOne(PresuntoResponsable::class);
    }

    // Usar el modelo correcto según tu migración
    public function archivos()
    {
        return $this->hasMany(ArchivoDenuncia::class);
    }

    // Scopes útiles
    public function scopePorCodigo($query, $codigo)
    {
        return $query->where('codigo_denuncia', $codigo);
    }

    public function scopeAnonimas($query)
    {
        return $query->where('tipo_denuncia', 'anonima');
    }

    public function scopeSinReserva($query)
    {
        return $query->where('tipo_denuncia', 'sin_reserva');
    }

    // Generar código de denuncia único con formato SIRDAH
    public static function generarCodigoDenuncia()
    {
        $año = Carbon::now()->year;
        $prefijo = "SIRDAH";
        
        // Buscar el último número del año actual
        $ultimaDenuncia = self::where('codigo_denuncia', 'like', "%-{$año}-{$prefijo}")
                             ->orderBy('codigo_denuncia', 'desc')
                             ->first();
        
        if ($ultimaDenuncia) {
            // Extraer el número del código existente
            $partes = explode('-', $ultimaDenuncia->codigo_denuncia);
            $ultimoNumero = intval($partes[0]);
            $nuevoNumero = $ultimoNumero + 1;
        } else {
            // Primer registro del año
            $nuevoNumero = 1;
        }
        
        // Formatear con ceros a la izquierda (4 dígitos)
        $numeroFormateado = str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
        
        return "{$numeroFormateado}-{$año}-{$prefijo}";
    }

    // Verificar si tiene medios probatorios
    public function tieneMediosProbatorios()
    {
        return $this->archivos()->count() > 0;
    }

    // Obtener total de archivos
    public function getTotalArchivosAttribute()
    {
        return $this->archivos()->count();
    }

    // Obtener tamaño total de archivos
    public function getTamañoTotalAttribute()
    {
        $totalBytes = $this->archivos()->sum('size');
        return $this->formatearTamaño($totalBytes);
    }

    private function formatearTamaño($bytes)
    {
        if ($bytes === 0) return '0 Bytes';
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }
}