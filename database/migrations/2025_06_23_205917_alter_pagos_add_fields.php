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
        Schema::table('pagos', function (Blueprint $table) {
            // Reducir longitud de numero_transaccion
            $table->string('numero_transaccion', 20)->nullable()->change();

            // Campos específicos
            $table->string('numero_tarjeta', 4)->nullable()->after('confirmado');
            $table->string('fecha_expiracion', 5)->nullable()->after('numero_tarjeta');
            $table->string('codigo_seguridad', 3)->nullable()->after('fecha_expiracion');
            $table->date('fecha_transaccion')->nullable()->after('codigo_seguridad');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            // Revertir la longitud del campo
            $table->string('numero_transaccion', 50)->nullable()->change();

            // Eliminar columnas nuevas
            $table->dropColumn([
                'numero_tarjeta',
                'fecha_expiracion',
                'codigo_seguridad',
                'fecha_transaccion',
            ]);
        });
    }
};
