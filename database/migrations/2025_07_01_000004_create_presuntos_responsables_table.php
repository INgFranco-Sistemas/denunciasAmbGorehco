<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
      Schema::create('presuntos_responsables', function (Blueprint $table) {
          $table->id();
          $table->foreignId('denuncia_id')->constrained('denuncias')->onDelete('cascade');
          
          $table->enum('tipo', ['natural', 'juridica']);
          
          // Para persona natural
          $table->string('nombres')->nullable();
          $table->string('apellido_paterno')->nullable();
          $table->string('apellido_materno')->nullable();
          $table->string('dni', 8)->nullable();
          
          // Para persona jurídica
          $table->string('razon_social')->nullable();
           $table->string('detalle')->nullable();
          $table->string('ruc', 11)->nullable();
          $table->string('representante_legal')->nullable();
          $table->string('cargo_representante')->nullable();
          $table->string('estado')->nullable();
          $table->string('actividad_economica')->nullable();
          
          // Dirección
          $table->text('direccion')->nullable();
          $table->string('distrito')->nullable();
          $table->string('provincia')->nullable();
          $table->string('departamento')->nullable();
          $table->string('ubigeo')->nullable();
          $table->timestamps();
          
          $table->index('denuncia_id');
      });
  }

  public function down()
  {
      Schema::dropIfExists('presuntos_responsables');
       Schema::table('presuntos_responsables', function (Blueprint $table) {
        $table->dropColumn('detalle');
    });
  }
};
