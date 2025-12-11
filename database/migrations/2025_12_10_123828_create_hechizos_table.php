<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hechizos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('efecto');
            $table->string('image')->nullable();
            $table->foreignId('clase_id')->constrained('clases')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hechizos');
    }
};
