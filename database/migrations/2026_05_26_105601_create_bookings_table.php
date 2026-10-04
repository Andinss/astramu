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
    Schema::create('bookings', function (Blueprint $table) {
        $table->uuid('id')->primary()->unique();
        $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignUuid('room_id')->constrained('rooms')->onDelete('cascade');
        $table->string('booking_code')->unique();
        $table->date('date');
        $table->time('start_time');
        $table->time('end_time');
        $table->string('activity_name');
        $table->integer('participants');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
