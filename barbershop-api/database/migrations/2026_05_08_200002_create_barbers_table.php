<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Un barbero es un perfil extendido de un usuario con rol 'barber'.
        // Separamos la tabla para no contaminar users con campos específicos del barbero.
        Schema::create('barbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('bio')->nullable();
            $table->string('specialty')->nullable();
            $table->unsignedSmallInteger('years_experience')->default(0);
            $table->boolean('accepts_appointments')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Tabla pivot para los servicios que ofrece cada barbero
        Schema::create('barber_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barber_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->unique(['barber_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_service');
        Schema::dropIfExists('barbers');
    }
};
