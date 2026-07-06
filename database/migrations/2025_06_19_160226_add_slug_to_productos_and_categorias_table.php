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

        Schema::table('productos', function (Blueprint $table) {
            $table->string('slug', 80)->unique()->after('nombre');
        });

        Schema::table('categorias', function (Blueprint $table) {
            $table->string('slug', 80)->unique()->after('nombre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('productos', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->string('slug', 80)->nullable()->change();
        });

        Schema::table('categorias', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->string('slug', 80)->nullable()->change();
        });
    }
};
