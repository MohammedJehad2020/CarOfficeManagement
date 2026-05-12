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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile')->unique();
            $table->string('password');
            $table->string('address');
            $table->string('image')->nullable();
            $table->foreignId('office_id')->nullable()->constrained('car_offices','id')->cascadeOnDelete();
            $table->foreignId('car_id')->nullable()->constrained('cars','id')->cascadeOnDelete();
            $table->string('car_model')->nullable();
            $table->string('status')->nullable();
            $table->string('online')->nullable();
            $table->float('location_lon', 10, 6)->nullable();
            $table->float('location_lat', 10, 6)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
