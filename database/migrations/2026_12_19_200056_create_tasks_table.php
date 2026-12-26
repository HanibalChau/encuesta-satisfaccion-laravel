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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
    	    $table->string('nombre',255)->nullable();
            $table->string('mail',255)->nullable();
            $table->unsignedTinyInteger('calificacion')->nullable();
            $table->string('comentarios',500)->nullable();
            $table->string('codigo_kiwi')->default('KW-2027');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
