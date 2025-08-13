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
        Schema::create('suscriptions', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->integer('suscription_number')->unique();
            $table->foreignId('plan_id')->constrained('plans')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->enum('status', ['Activo', 'Suspendido', 'Terminado'])->default('Activo');
            $table->date('start_date')->default(now());
            $table->date('end_date')->nullable()->default(null);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suscriptions');
    }
};
