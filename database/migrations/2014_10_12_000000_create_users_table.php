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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id(); // id AUTO_INCREMENT
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->integer('edad')->nullable();
            $table->string('grado', 50)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
