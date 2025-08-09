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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('client_id')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('collaborator_id')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->string('address');
            $table->date('completed_at')->nullable();
            $table->date('scheduled_at');
            $table->enum('status', ['completado', 'pendiente', 'cancelado'])->default('pendiente');
            $table->text('observations')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
