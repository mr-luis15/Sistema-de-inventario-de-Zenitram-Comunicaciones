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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('sale_number')->unique();
            $table->foreignId('client_id')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('order_id')->constrained('orders')->onDelete('restrict')->onUpdate('cascade');
            $table->decimal('total', 15, 2);
            $table->enum('status', ['pagada', 'cancelada'])->default('pagada');
            $table->string('payment_method')->nullable();
            $table->boolean('invoice_generated')->default(false);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
