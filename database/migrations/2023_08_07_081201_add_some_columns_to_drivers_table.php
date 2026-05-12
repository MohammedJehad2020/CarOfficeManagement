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
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
            $table->string('gender')->nullable()->after('email');
            $table->string('id_card_number')->nullable()->after('password');
            $table->string('id_card_image')->nullable()->after('id_card_number');
            $table->string('id_card_expire_date')->nullable()->after('id_card_image');
            $table->string('license_number')->nullable()->after('id_card_expire_date');
            $table->string('license_image')->nullable()->after('license_number');
            $table->string('license_expire_date')->nullable()->after('license_image');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
