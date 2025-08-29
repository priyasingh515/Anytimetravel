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
        Schema::create('selfdriving_booking', function (Blueprint $table) {
            $table->id();
            $table->string('mobile')->nullable();
            $table->longText('start_address')->nullable();
            $table->longText('end_address')->nullable();
            $table->string('price')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->integer('status')->default(0); //0 pending, 1 rejected, 2 approved
            $table->string('carname')->nullable();
            $table->integer('order_id')->nullable();
            $table->string('coupon')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('selfdriving_booking');
    }
};
