<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('registros')) {
            Schema::create('registros', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->string('apellido');
                $table->string('correo')->unique();
                $table->string('telefono');
                $table->string('contrasena');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
