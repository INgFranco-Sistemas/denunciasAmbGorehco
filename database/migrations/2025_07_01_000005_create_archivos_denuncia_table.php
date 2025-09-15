<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('archivos_denuncia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('denuncia_id')->constrained('denuncias')->onDelete('cascade');
            
            $table->string('tipo_archivo');
            $table->string('nombre_documento');
            $table->string('archivo_original');
            $table->string('extension');
            $table->string('mime_type');
            $table->bigInteger('size');
            $table->string('size_formatted');
            $table->string('ruta_archivo'); // Ruta donde se guardó el archivo
            $table->longText('contenido_base64')->nullable(); // Opcional: guardar contenido
            
            $table->timestamps();
            
            $table->index('denuncia_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('archivos_denuncia');
    }
};