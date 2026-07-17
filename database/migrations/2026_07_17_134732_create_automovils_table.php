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
        Schema::create('automovils', function (Blueprint $table) {
            $table->id();
            $table->string("marca");
            $table->interger("modelo");
            $table->integer("cilindraje");
            $table->timestamps();

            $table->foreign('concecionario_id')
                ->references('id')
                ->on('concencionarios')
                ->nullOnDelete();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automovils');
    }
};
