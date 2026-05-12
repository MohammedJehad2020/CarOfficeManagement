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
        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->string('address');
            $table->foreignId('city_id')->nullable()->constrained('cities', 'id')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers', 'id')->cascadeOnDelete();
            $table->float('location_lon', 10, 6)->nullable();
            $table->float('location_lat', 10, 6)->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
