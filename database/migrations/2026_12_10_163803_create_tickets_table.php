<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Identificación
            $table->string('folio')->unique();
            $table->enum('tipo', [
                'queja_redes',
                'queja_sucursal',
                'merma',
                'devolucion_cliente'
            ]);

            // Relaciones
            $table->foreignId('sucursal_id')
                ->nullable()
                ->constrained('sucursales')
                ->restrictOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Información específica
            $table->string('plataforma')->nullable();
            $table->boolean('presencial')->nullable();
            $table->string('producto_reclamado');
            $table->dateTime('fecha_hora_compra')->nullable();
            $table->boolean('reporte_oportuno')->nullable();

            $table->text('condiciones_conservacion')->nullable();
            $table->text('identificacion_producto')->nullable();

            // Datos del cliente
            $table->string('nombre');
            $table->string('telefono', 30)->nullable();
            $table->string('correo')->nullable();

            // Declaración original
            $table->text('reporte');
            $table->text('respuesta');

            // Estado del ticket
            $table->enum('estado', [
                'pendiente',
                'en_proceso',
                'cerrado'
            ])->default('pendiente');

            // Cierre
            $table->foreignId('cerrado_por')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('solucion_cierre')->nullable();
            $table->timestamp('fecha_cierre')->nullable();

            $table->timestamps();

            $table->index(['tipo', 'estado']);
            $table->index('sucursal_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
