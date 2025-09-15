<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('denunciantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('denuncia_id')->constrained('denuncias')->onDelete('cascade');
            
            // Datos básicos
            $table->enum('tipo', ['natural', 'juridica']);
            $table->string('email');
            $table->string('telefono')->nullable();
            
            // Para persona natural
            $table->string('nombres')->nullable();
            $table->string('apellido_paterno')->nullable();
            $table->string('apellido_materno')->nullable();
            $table->string('dni', 8)->nullable();
            $table->enum('genero', ['masculino', 'femenino', 'otro'])->nullable();
            
            // Para persona jurídica
            $table->string('razon_social')->nullable();
            $table->string('ruc', 11)->nullable();
            $table->string('representante_legal')->nullable();
            
            // Dirección
            $table->text('direccion')->nullable();
            $table->string('distrito')->nullable();
            $table->string('provincia')->nullable();
            $table->string('departamento')->nullable();
            
            // Control
            $table->boolean('es_representante')->default(false);
            $table->timestamps();
            
            $table->index(['denuncia_id', 'es_representante']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('denunciantes');
    }
};