<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Preparada para integrar Stripe u otro gateway en el futuro.
         * Por ahora el pago se registra como 'cash' o 'card' manualmente.
         * gateway_transaction_id guardará el ID de Stripe cuando se integre.
         */
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('users')->restrictOnDelete();
            $table->decimal('amount', 8, 2);
            $table->string('method')->default('cash'); // 'cash', 'card', 'transfer'
            $table->string('status')->default('pending'); // 'pending', 'completed', 'refunded'
            $table->string('gateway_transaction_id')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
