
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manuales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_manual_id')
                ->constrained('categorias_manuales')
                ->restrictOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('archivo');
            $table->boolean('activo')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manuales');
    }
};
