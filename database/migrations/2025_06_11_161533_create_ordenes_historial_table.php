<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ordenes_historial', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('ordenes');
            $table->enum('estado_anterior', ['pendiente', 'pagado', 'enviado', 'completado', 'cancelado']);
            $table->enum('estado_nuevo', ['pendiente', 'pagado', 'enviado', 'completado', 'cancelado']);
            $table->timestamp('fecha')->useCurrent();
            $table->text('comentario')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordenes_historial');
    }
};
