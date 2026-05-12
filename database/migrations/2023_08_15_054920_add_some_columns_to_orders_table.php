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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('arrive_time')->default(0)->after('status');
            $table->string('pickUp_time')->default(0)->after('arrive_time');
            $table->string('pickOff_time')->default(0)->after('pickUp_time');
            $table->string('waiting_time')->default(0)->after('pickOff_time');
            $table->string('waiting_cost')->default(0)->after('waiting_time');
            $table->string('duration_from_arrived_to_pickOff')->default(0)->after('waiting_cost');
            $table->string('driver_profit')->default(0)->after('duration_from_arrived_to_pickOff');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('arrive_time');
            $table->dropColumn('pickUp_time');
            $table->dropColumn('pickOff_time');
            $table->dropColumn('waiting_time');
            $table->dropColumn('waiting_cost');
            $table->dropColumn('duration_from_arrived_to_pickOff');
            $table->dropColumn('driver_profit');
        });
    }
};
