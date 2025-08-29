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
        Schema::table('users', function (Blueprint $table) {
            $table->string('last_name')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('aadhar_number')->nullable()->after('password');
            $table->string('aadhar_image_front')->nullable()->after('aadhar_number');
            $table->string('aadhar_image_back')->nullable()->after('aadhar_image_front');
            $table->string('driving_license_image')->nullable()->after('aadhar_image_back');
            $table->string('occupation_doc')->nullable()->after('driving_license_image');
            $table->string('profile_image')->nullable()->after('occupation_doc');
            $table->string('driving_license_number')->nullable()->after('profile_image');
            $table->string('occupation')->nullable()->after('driving_license_number');
            $table->string('emergency_contact')->nullable()->after('occupation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
