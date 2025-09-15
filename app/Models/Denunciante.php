<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denunciante extends Model
{
    use HasFactory;

    protected $fillable = [
        'denuncia_id',
        'tipo',
        'email',
        'telefono',
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'dni',
        'genero',
        'razon_social',
        'ruc',
        'representante_legal',
        'direccion',
        'distrito',
        'provincia',
        'departamento',
        'es_representante'
    ];

    protected $casts = [
        'es_representante' => 'boolean'
    ];

    // Relaciones
    public function denuncia()
    {
        return $this->belongsTo(Denuncia::class);
    }

    // Métodos auxiliares
    public function esPersonaNatural()
    {
        return $this->tipo === 'natural';
    }

    public function esPersonaJuridica()
    {
        return $this->tipo === 'juridica';
    }

    public function getNombreCompletoAttribute()
    {
        if ($this->esPersonaNatural()) {
            return trim($this->nombres . ' ' . $this->apellido_paterno . ' ' . $this->apellido_materno);
        }
        
        return $this->razon_social;
    }
}