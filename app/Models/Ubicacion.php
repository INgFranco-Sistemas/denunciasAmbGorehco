<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ubicacion extends Model
{
    use HasFactory;

    protected $table = 'ubicaciones';

    protected $fillable = [
        'denuncia_id',
        'latitud',
        'longitud',
        'direccion',
        'distrito',
        'provincia',
        'departamento',
        'codigo_postal',
        'tipo_ubicacion',
        
    ];

    protected $casts = [
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
       
    ];

    // Relaciones
    public function denuncia()
    {
        return $this->belongsTo(Denuncia::class);
    }

    // Métodos auxiliares
    public function getDireccionCompletaAttribute()
    {
        $partes = array_filter([
            $this->direccion,
            $this->distrito,
            $this->provincia,
            $this->departamento
        ]);

        return implode(', ', $partes);
    }
}