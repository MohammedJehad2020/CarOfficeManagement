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
            $table->string('from_title')->nullable()->after('customer_id');
            $table->float('from_lon', 10, 6)->nullable()->after('address_from');
            $table->float('from_lat', 10, 6)->nullable()->after('from_lon');
            $table->string('to_title')->nullable()->after('from_lat');
            $table->float('to_lon', 10, 6)->nullable()->after('address_to');
            $table->float('to_lat', 10, 6)->nullable()->after('to_lon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('from_title');
            $table->dropColumn('from_lon');
            $table->dropColumn('from_lat');
            $table->dropColumn('to_title');
            $table->dropColumn('to_lon');
            $table->dropColumn('to_lat');

        });
    }
};
