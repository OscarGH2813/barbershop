<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('barber_id')->constrained()->restrictOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();

            $table->dateTime('starts_at');
            $table->dateTime('ends_at'); // calculado: starts_at + service.duration_minutes

            $table->string('status')->default('pending'); // AppointmentStatus enum

            // Precios guardados al momento de la reserva para auditoría
            $table->decimal('base_price', 8, 2);
            $table->decimal('dynamic_increment', 8, 2)->default(0);
            $table->decimal('discount_amount', 8, 2)->default(0);
            $table->decimal('final_price', 8, 2); // lo que paga el cliente

            $table->text('notes')->nullable(); // notas del cliente al reservar
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Índices para consultas frecuentes de disponibilidad
            $table->index(['barber_id', 'starts_at', 'status']);
            $table->index(['client_id', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
