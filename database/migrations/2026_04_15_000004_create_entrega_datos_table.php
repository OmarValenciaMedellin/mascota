<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('entrega_datos')) {
            Schema::create('entrega_datos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('nombre');
                $table->string('apellido');
                $table->string('email');
                $table->string('telefono');
                $table->string('direccion');
                $table->string('ciudad');
                $table->string('codigo_postal');
                $table->string('pais');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('entrega_datos');
    }
};
