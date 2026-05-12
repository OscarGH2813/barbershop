<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Cada regla define UNA condición y su incremento.
         * El PricingService evalúa todas las reglas activas y suma los incrementos
         * que se cumplan, respetando siempre el max_price del servicio.
         *
         * type posibles:
         *   - 'weekend'         → aplica en sábado y domingo
         *   - 'hours_before'    → aplica si faltan menos de X horas para la cita
         *   - 'date_range'      → aplica entre start_date y end_date
         *   - 'high_demand'     → aplica cuando hay más de X citas en el mismo slot
         */
        Schema::create('dynamic_price_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // 'weekend', 'hours_before', 'date_range', 'high_demand'
            $table->decimal('increment', 8, 2); // cuánto se suma al precio base
            $table->json('conditions')->nullable(); // datos específicos de cada tipo de regla
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('priority')->default(0); // menor número = mayor prioridad
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dynamic_price_rules');
    }
};
