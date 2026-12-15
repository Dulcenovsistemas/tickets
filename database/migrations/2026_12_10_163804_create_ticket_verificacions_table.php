<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_verificaciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            // Supervisor que realiza la revisión
            $table->foreignId('supervisor_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Resultado de la verificación
            $table->enum('resultado', [
                'coincide',
                'no_coincide',
                'no_verificado'
            ])->default('no_verificado');

            // ¿Se logró contactar al cliente?
            $table->boolean('cliente_contactado')->default(false);

            // Observaciones del supervisor
            $table->text('observaciones')->nullable();

            // Fecha de revisión
            $table->timestamp('fecha_verificacion')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_verificaciones');
    }
};
