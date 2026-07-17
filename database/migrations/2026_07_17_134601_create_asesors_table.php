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
        Schema::create('asesors', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("email")->unique();
            $table->string("cell");

            // Relación con concencionarios
            $table->unsignedBigInteger('concecionario_id');
            $table->foreign('concecionario_id')
                ->references('id')
                ->on('concencionarios')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->timestamps(); // SOLO una vez
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asesors');
    }
};
