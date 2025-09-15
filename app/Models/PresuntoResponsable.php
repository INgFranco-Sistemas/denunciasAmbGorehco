<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresuntoResponsable extends Model
{
  use HasFactory;

  protected $table = 'presuntos_responsables';

  protected $fillable = [
    'denuncia_id',
    'tipo',
    'nombres',
    'apellido_paterno',
    'apellido_materno',
    'dni',
    'razon_social',
    'detalle',
    'ruc',
    'representante_legal',
    'cargo_representante',
    'estado',
    'actividad_economica',
    'direccion',
    'distrito',
    'provincia',
    'departamento',
    'ubigeo',
    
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
