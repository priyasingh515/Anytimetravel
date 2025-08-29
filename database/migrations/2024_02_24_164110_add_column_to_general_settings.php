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
        Schema::table('general_settings', function (Blueprint $table) {
            $table->string('fact1')->nullable();
            $table->string('fact2')->nullable();
            $table->string('fact3')->nullable();
            $table->string('fact4')->nullable();
            $table->string('fact1_value')->nullable();
            $table->string('fact2_value')->nullable();
            $table->string('fact3_value')->nullable();
            $table->string('fact4_value')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            //
        });
    }
};
