<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lleva la cuenta acumulada de servicios completados por cliente.
        // Cuando completed_count llega a 10, se genera automáticamente un descuento del 15%.
        Schema::create('loyalty_rewards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('completed_count')->default(0);
            $table->unsignedInteger('total_services_redeemed')->default(0); // cuántas veces aplicó el descuento
            $table->timestamp('last_service_at')->nullable();
            $table->timestamps();

            $table->unique('client_id');
        });

        // Historial de cada aplicación de descuento por fidelización
        Schema::create('loyalty_discount_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('appointment_id')->constrained()->cascadeOnDelete();
            $table->decimal('discount_percentage', 5, 2); // porcentaje aplicado (15.00)
            $table->decimal('discount_amount', 8, 2);     // importe descontado en euros
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loyalty_discount_logs');
        Schema::dropIfExists('loyalty_rewards');
    }
};
