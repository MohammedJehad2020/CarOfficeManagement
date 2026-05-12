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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders','id')->cascadeOnDelete();
            $table->foreignId('office_id')->nullable()->constrained('car_offices','id')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers','id')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers','id')->cascadeOnDelete();
            $table->integer('rate')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
