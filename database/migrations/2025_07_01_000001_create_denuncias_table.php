<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('denuncias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_denuncia')->unique();
            $table->enum('tipo_denuncia', ['anonima', 'sin_reserva']);
            $table->enum('estado', ['registrada',  'recibida'])->default('registrada');
            
            // Datos del problema ambiental
            $table->text('descripcion_problema')->nullable();
            // Datos del denunciado
            $table->enum('identifico_causante', ['si', 'no'])->nullable();
            $table->enum('conoce_dni_ruc', ['si', 'no'])->nullable();
            $table->enum('tipo_persona', ['natural', 'juridica'])->nullable();
            
            // Medios probatorios
            $table->enum('cuenta_medios_probatorios', ['si', 'no'])->nullable();
            $table->integer('total_archivos')->default(0);
            
            // Metadatos
            $table->json('datos_completos')->nullable(); // Para almacenar todos los datos de sesión
            $table->timestamps();
            
            $table->index(['codigo_denuncia', 'tipo_denuncia']);
            $table->index('estado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('denuncias');
    }
};