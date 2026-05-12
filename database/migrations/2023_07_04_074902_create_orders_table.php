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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('office_id')->nullable()->constrained('car_offices','id')->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('drivers','id')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers','id')->cascadeOnDelete();
            $table->string('address_from')->nullable();
            $table->string('address_to')->nullable();
            $table->string('started_at')->nullable();
            $table->string('end_at')->nullable();
            $table->double('cost')->default(0);
            $table->double('commission_value')->nullable();
            $table->double('distance')->default(0);
            $table->string('duration')->nullable();
            $table->string('office_notes')->nullable();
            $table->string('customer_notes')->nullable();
            $table->string('driver_notes')->nullable();
            $table->string('status')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
