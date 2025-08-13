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
        /*
        Schema::create('return_requests', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('client_id')->constrained('users')->onDelete('restrinct')->onUpdate('cascade');
            $table->foreignId('sale_id')->constrained('sales')->onDelete('restrinct')->onUpdate('cascade');
            $table->foreignId('aprobed_by')->constrained('users')->onDelete('restrinct')->onUpdate('cascade');
            $table->enum('status', ['aprobado', 'no aprobado', 'pendiente']);
            $table->text('reason')->nullable();
        });

        Schema::create('return_request_details', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('return_request_id')->constrained('return_requests')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrinct')->onUpdate('cascade');
            $table->integer('requested_quantity');
            $table->decimal('subtotal', 2);
        });
        */

        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('sale_id')->constrained('sales')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('aprobed_by')->constrained('users')->onDelete('restrict')->onUpdate('cascade');
            $table->enum('status', ['aprobado', 'no aprobado', 'pendiente']);
            $table->text('reason');
            $table->decimal('total', 10, 2);
            $table->softDeletes();
        });

        Schema::create('return_details', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('return_id')->constrained('returns')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict')->onUpdate('cascade');
            $table->integer('quantity_returned');
            $table->decimal('subtotal', 10, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_details');
        Schema::dropIfExists('returns');
    }
};
